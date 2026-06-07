<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\WorkLog;
use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class WorkLogExcelController extends Controller
{
    private const DEFAULT_PROJECT_NAME = 'اداری - داخل سازمانی';
    private const LEGACY_DEFAULT_PROJECT_NAME = 'اداری-داخل سازمانی';

    public function importView()
    {
        return view('worklog.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:10240',
        ]);

        try {
            $rows = $this->readRows($request->file('file')->getRealPath());

            if ($this->isAttendanceDeviceFile($rows)) {
                [$importedCount, $errors] = $this->importAttendanceRows($rows);
            } else {
                [$importedCount, $errors] = $this->importManualRows($rows);
            }

            $message = "{$importedCount} رکورد کارکرد با موفقیت وارد شد.";
            if ($errors) {
                $message .= ' خطاها: ' . implode(' | ', array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $message .= ' و ' . (count($errors) - 5) . ' خطای دیگر';
                }
            }

            return back()->with('success', $message);
        } catch (\Throwable $e) {
            Log::error('WorkLog import error: ' . $e->getMessage());

            return back()->with('error', 'خطا در پردازش فایل: ' . $e->getMessage());
        }
    }

    public function export()
    {
        $workLogs = WorkLog::with(['employee', 'project'])
            ->orderBy('work_date', 'desc')
            ->orderBy('start_time')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="worklogs_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($workLogs) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fwrite($file, "sep=,\r\n");
            fputcsv($file, ['work_date', 'employee_code', 'project_name', 'hours', 'work_time']);

            foreach ($workLogs as $workLog) {
                fputcsv($file, [
                    optional($workLog->work_date)->format('Y-m-d'),
                    $workLog->employee?->full_name,
                    $workLog->project?->name,
                    $workLog->hours,
                    $workLog->time_range,
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="attendance_device_template.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fwrite($file, "sep=,\r\n");
            fputcsv($file, ['user_id', 'user_name', 'jalali_datetime', 'gregorian_datetime']);
            fputcsv($file, ['1', 'Employee Name', '1403/03/17 08:00', '2024-06-06 08:00']);
            fputcsv($file, ['1', 'Employee Name', '1403/03/17 16:00', '2024-06-06 16:00']);
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function importAttendanceRows(array $rows): array
    {
        $project = $this->getDefaultProject();

        $errors = [];
        $grouped = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $employeeKey = trim((string) ($row['user_id'] ?? ''));
            $employeeName = trim((string) ($row['user_name'] ?? ''));
            $dateTime = $this->convertAttendanceDateTime(
                (string) ($row['gregorian_datetime'] ?? ''),
                (string) ($row['jalali_datetime'] ?? '')
            );

            if (!$employeeKey && !$employeeName) {
                $errors[] = "ردیف {$rowNumber}: شناسه یا نام کاربر ندارد.";
                continue;
            }

            if (!$dateTime) {
                $errors[] = "ردیف {$rowNumber}: زمان تردد معتبر نیست.";
                continue;
            }

            $employee = $this->findEmployee($employeeKey, $employeeName);
            if (!$employee) {
                $errors[] = "ردیف {$rowNumber}: پرسنل '{$employeeKey} {$employeeName}' پیدا نشد.";
                continue;
            }

            $workDate = $dateTime->format('Y-m-d');
            $groupKey = $employee->id . '|' . $workDate;
            $grouped[$groupKey]['employee'] = $employee;
            $grouped[$groupKey]['date'] = $workDate;
            $grouped[$groupKey]['times'][] = $dateTime;
        }

        $importedCount = 0;

        foreach ($grouped as $group) {
            $times = collect($group['times'])->sortBy(fn (Carbon $time) => $time->timestamp)->values();

            if ($times->count() < 2) {
                $errors[] = "{$group['employee']->full_name} در تاریخ {$group['date']}: کمتر از دو تردد دارد.";
                continue;
            }

            $start = $times->first();
            $end = $times->last();
            $hours = round($start->diffInMinutes($end) / 60, 2);

            if ($hours <= 0) {
                $errors[] = "{$group['employee']->full_name} در تاریخ {$group['date']}: زمان کار معتبر نیست.";
                continue;
            }

            if (WorkLog::where('employee_id', $group['employee']->id)->where('work_date', $group['date'])->exists()) {
                $errors[] = "{$group['employee']->full_name} در تاریخ {$group['date']}: قبلا کارکرد ثبت شده است.";
                continue;
            }

            $hourlyRate = (float) ($group['employee']->hourly_rate ?: 0);

            $this->createWorkLog([
                'employee_id' => $group['employee']->id,
                'project_id' => $project->id,
                'work_date' => $group['date'],
                'start_time' => $start->format('H:i'),
                'end_time' => $end->format('H:i'),
                'hours' => $hours,
                'description' => 'ورود از دستگاه تردد',
                'hourly_rate' => $hourlyRate,
                'total_amount' => $hours * $hourlyRate,
            ]);

            $importedCount++;
        }

        return [$importedCount, $errors];
    }

    private function importManualRows(array $rows): array
    {
        $importedCount = 0;
        $errors = [];

        foreach ($rows as $index => $rowData) {
            $rowNumber = $index + 2;
            $missing = collect(['work_date', 'employee_code', 'project_name', 'hours', 'work_time'])
                ->first(fn ($key) => empty($rowData[$key]));

            if ($missing) {
                $errors[] = "ردیف {$rowNumber}: ستون {$missing} مقدار ندارد.";
                continue;
            }

            $employee = $this->findEmployee((string) $rowData['employee_code']);
            if (!$employee) {
                $errors[] = "ردیف {$rowNumber}: پرسنل '{$rowData['employee_code']}' پیدا نشد.";
                continue;
            }

            $project = $this->findProject((string) $rowData['project_name']);
            if (!$project) {
                $errors[] = "ردیف {$rowNumber}: پروژه '{$rowData['project_name']}' پیدا نشد.";
                continue;
            }

            $workDate = $this->convertDate((string) $rowData['work_date']);
            [$startTime, $endTime] = $this->convertTimeRange((string) $rowData['work_time']);
            $hours = (float) str_replace(',', '.', $rowData['hours']);

            if (!$workDate || !$startTime || !$endTime || $hours <= 0) {
                $errors[] = "ردیف {$rowNumber}: تاریخ، ساعت کار یا زمان کار معتبر نیست.";
                continue;
            }

            if (WorkLog::where('employee_id', $employee->id)->where('work_date', $workDate)->exists()) {
                $errors[] = "ردیف {$rowNumber}: برای این پرسنل در این تاریخ قبلا کارکرد ثبت شده است.";
                continue;
            }

            $hourlyRate = (float) ($employee->hourly_rate ?: 0);

            $this->createWorkLog([
                'employee_id' => $employee->id,
                'project_id' => $project->id,
                'work_date' => $workDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'hours' => $hours,
                'description' => null,
                'hourly_rate' => $hourlyRate,
                'total_amount' => $hours * $hourlyRate,
            ]);

            $importedCount++;
        }

        return [$importedCount, $errors];
    }

    private function createWorkLog(array $attributes): WorkLog
    {
        $workLog = new WorkLog($attributes);

        // Some existing databases were created without AUTO_INCREMENT on work_logs.id.
        $workLog->id = ((int) WorkLog::max('id')) + 1;
        $workLog->save();

        return $workLog;
    }

    private function getDefaultProject(): Project
    {
        $project = Project::where('name', self::DEFAULT_PROJECT_NAME)->first();

        if ($project) {
            return $project;
        }

        $legacyProject = Project::where('name', self::LEGACY_DEFAULT_PROJECT_NAME)->first();

        if ($legacyProject) {
            $legacyProject->name = self::DEFAULT_PROJECT_NAME;
            $legacyProject->save();

            return $legacyProject;
        }

        $project = new Project([
            'name' => self::DEFAULT_PROJECT_NAME,
            'description' => 'پروژه پیش فرض برای ورود اطلاعات دستگاه تردد',
            'status' => 'active',
        ]);

        // Some existing databases were created without AUTO_INCREMENT on projects.id.
        $project->id = ((int) Project::max('id')) + 1;
        $project->save();

        return $project;
    }

    private function readRows(string $filePath): array
    {
        $rows = [];
        $separator = $this->detectSeparator($filePath);

        if (($handle = fopen($filePath, 'r')) !== false) {
            $headerRow = fgetcsv($handle, 1000, $separator) ?: [];
            if (isset($headerRow[0]) && str_starts_with(strtolower(trim($headerRow[0])), 'sep=')) {
                $headerRow = fgetcsv($handle, 1000, $separator) ?: [];
            }

            $headers = $this->cleanHeaders($headerRow);

            while (($data = fgetcsv($handle, 1000, $separator)) !== false) {
                if (!empty(array_filter($data))) {
                    $rows[] = $this->combineRow($headers, $data);
                }
            }

            fclose($handle);
        }

        return $rows;
    }

    private function combineRow(array $headers, array $row): array
    {
        $row = array_slice(array_pad($row, count($headers), null), 0, count($headers));

        return array_combine($headers, $row);
    }

    private function detectSeparator(string $filePath): string
    {
        $handle = fopen($filePath, 'r');
        $firstLine = fgets($handle);
        fclose($handle);

        $detectedSeparator = ',';
        $maxCount = 0;

        foreach ([',', ';', "\t", '|'] as $separator) {
            $count = substr_count($firstLine, $separator);
            if ($count > $maxCount) {
                $maxCount = $count;
                $detectedSeparator = $separator;
            }
        }

        return $detectedSeparator;
    }

    private function cleanHeaders(array $headers): array
    {
        return array_map(function ($header) {
            $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);
            $header = trim(str_replace([' ', '-', '‌'], '_', $header));

            return match ($header) {
                'شناسه_کاربر', 'user_id', 'userid', 'employee_code' => 'user_id',
                'نام_کاربر', 'user_name', 'username', 'employee' => 'user_name',
                'زمان_تردد(شمسی)', 'زمان_تردد_شمسی', 'jalali_datetime' => 'jalali_datetime',
                'زمان_تردد(میلادی)', 'زمان_تردد_میلادی', 'gregorian_datetime' => 'gregorian_datetime',
                'تاریخ', 'date', 'work_date' => 'work_date',
                'پرسنل', 'employee_code' => 'employee_code',
                'پروژه', 'project', 'project_name' => 'project_name',
                'ساعت_کار', 'hours', 'work_hours' => 'hours',
                'زمان_کار', 'time', 'work_time' => 'work_time',
                default => strtolower($header),
            };
        }, $headers);
    }

    private function isAttendanceDeviceFile(array $rows): bool
    {
        $firstRow = $rows[0] ?? [];

        return array_key_exists('user_id', $firstRow)
            && array_key_exists('user_name', $firstRow)
            && (array_key_exists('gregorian_datetime', $firstRow) || array_key_exists('jalali_datetime', $firstRow));
    }

    private function findEmployee(string $value = '', string $name = ''): ?Employee
    {
        $value = trim($value);
        $name = trim($name);

        return Employee::query()
            ->when($value !== '', function ($query) use ($value) {
                $query->where('id', $value)->orWhere('national_code', $value);
            })
            ->when($name !== '', function ($query) use ($name) {
                $query->orWhereRaw("CONCAT(first_name, ' ', last_name) = ?", [$name]);
            })
            ->first();
    }

    private function findProject(string $value): ?Project
    {
        $value = trim($value);

        return Project::query()
            ->where('id', $value)
            ->orWhere('name', $value)
            ->first();
    }

    private function convertAttendanceDateTime(string $gregorian, string $jalali): ?Carbon
    {
        $gregorian = trim($gregorian);
        $jalali = trim($jalali);

        if ($gregorian !== '') {
            foreach (['Y-m-d H:i:s', 'Y-m-d H:i', 'Y/m/d H:i:s', 'Y/m/d H:i'] as $format) {
                try {
                    return Carbon::createFromFormat($format, $gregorian);
                } catch (\Throwable) {
                }
            }

            try {
                return Carbon::parse($gregorian);
            } catch (\Throwable) {
            }
        }

        if ($jalali !== '') {
            try {
                $normalized = str_replace('/', '-', $jalali);
                return Carbon::instance(Verta::parse($normalized)->datetime());
            } catch (\Throwable) {
            }
        }

        return null;
    }

    private function convertDate(string $dateString): ?string
    {
        $dateString = trim($dateString);

        foreach (['Y-m-d', 'Y/m/d', 'd-m-Y', 'd/m/Y', 'm-d-Y', 'm/d/Y'] as $format) {
            $date = \DateTime::createFromFormat($format, $dateString);
            if ($date !== false) {
                return $date->format('Y-m-d');
            }
        }

        return null;
    }

    private function convertTime(string $timeString): ?string
    {
        if (preg_match('/^(\d{1,2}):(\d{2})/', trim($timeString), $matches)) {
            $hour = (int) $matches[1];
            $minute = (int) $matches[2];

            if ($hour >= 0 && $hour <= 23 && $minute >= 0 && $minute <= 59) {
                return sprintf('%02d:%02d', $hour, $minute);
            }
        }

        return null;
    }

    private function convertTimeRange(string $timeRange): array
    {
        $parts = preg_split('/\s*(?:-|–|—|تا|الی|,|،)\s*/u', trim($timeRange));

        if (count($parts) < 2) {
            return [null, null];
        }

        return [$this->convertTime($parts[0]), $this->convertTime($parts[1])];
    }
}
