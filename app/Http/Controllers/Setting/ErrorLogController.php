<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class ErrorLogController extends Controller
{
    /**
     * Display a listing of error logs
     */
    public function index()
    {
        $data = [
            'title' => 'Error Logs',
            'mods' => 'error_log',
        ];

        $logPath = storage_path('logs');
        $logFiles = [];

        if (File::isDirectory($logPath)) {
            $files = File::files($logPath);
            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'log') {
                    $logFiles[] = [
                        'name' => $file->getFilename(),
                        'path' => $file->getPathname(),
                        'size' => $this->formatFileSize($file->getSize()),
                        'size_bytes' => $file->getSize(),
                        'modified' => Carbon::createFromTimestamp($file->getMTime())->format('d M Y H:i:s'),
                        'modified_timestamp' => $file->getMTime(),
                    ];
                }
            }

            // Sort by modified date (newest first)
            usort($logFiles, function ($a, $b) {
                return $b['modified_timestamp'] - $a['modified_timestamp'];
            });
        }

        $data['logFiles'] = $logFiles;

        return view($this->defaultLayout('error_log.index'), $data);
    }

    /**
     * View a specific log file
     */
    public function show(Request $request)
    {
        $filename = $request->get('file');
        
        if (!$filename) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $logPath = storage_path('logs/' . $filename);

        // Security check - prevent directory traversal
        if (!File::exists($logPath) || strpos(realpath($logPath), realpath(storage_path('logs'))) !== 0) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $data = [
            'title' => 'View Log: ' . $filename,
            'mods' => 'error_log',
            'filename' => $filename,
        ];

        // Read file content and parse into entries
        $content = File::get($logPath);
        $entries = $this->parseLogEntries($content);

        $data['entries'] = $entries;
        $data['totalEntries'] = count($entries);
        $data['fileSize'] = $this->formatFileSize(File::size($logPath));

        return view($this->defaultLayout('error_log.show'), $data);
    }

    /**
     * Download a log file
     */
    public function download(Request $request)
    {
        $filename = $request->get('file');
        
        if (!$filename) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $logPath = storage_path('logs/' . $filename);

        // Security check - prevent directory traversal
        if (!File::exists($logPath) || strpos(realpath($logPath), realpath(storage_path('logs'))) !== 0) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        return response()->download($logPath);
    }

    /**
     * Clear a specific log file
     */
    public function clear(Request $request)
    {
        try {
            $filename = $request->get('file');
            
            if (!$filename) {
                return response()->json(['error' => 'File tidak ditemukan'], 404);
            }

            $logPath = storage_path('logs/' . $filename);

            // Security check - prevent directory traversal
            if (!File::exists($logPath) || strpos(realpath($logPath), realpath(storage_path('logs'))) !== 0) {
                return response()->json(['error' => 'File tidak ditemukan'], 404);
            }

            // Clear the file content instead of deleting
            File::put($logPath, '');

            return response()->json([
                'message' => 'Log file "' . $filename . '" berhasil dikosongkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mengosongkan log: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a specific log file
     */
    public function delete(Request $request)
    {
        try {
            $filename = $request->get('file');
            
            if (!$filename) {
                return response()->json(['error' => 'File tidak ditemukan'], 404);
            }

            $logPath = storage_path('logs/' . $filename);

            // Security check - prevent directory traversal
            if (!File::exists($logPath) || strpos(realpath($logPath), realpath(storage_path('logs'))) !== 0) {
                return response()->json(['error' => 'File tidak ditemukan'], 404);
            }

            // Don't delete the current day's log file
            if ($filename === 'laravel.log') {
                File::put($logPath, '');
                return response()->json([
                    'message' => 'Log file "laravel.log" berhasil dikosongkan (file utama tidak bisa dihapus)'
                ]);
            }

            File::delete($logPath);

            return response()->json([
                'message' => 'Log file "' . $filename . '" berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menghapus log: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear all log files
     */
    public function clearAll()
    {
        try {
            $logPath = storage_path('logs');
            $files = File::files($logPath);
            $cleared = 0;

            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'log') {
                    if ($file->getFilename() === 'laravel.log') {
                        // Just clear the main log file, don't delete
                        File::put($file->getPathname(), '');
                    } else {
                        File::delete($file->getPathname());
                    }
                    $cleared++;
                }
            }

            return response()->json([
                'message' => $cleared . ' log file(s) berhasil dibersihkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal membersihkan logs: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Parse log file content into structured entries
     */
    private function parseLogEntries($content)
    {
        $entries = [];
        
        // Split by Laravel log entry pattern
        $pattern = '/\[(\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2})\]\s+(\w+)\.(\w+):\s+(.*?)(?=\[\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2}\]|$)/s';
        
        preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);

        foreach ($matches as $index => $match) {
            $entries[] = [
                'id' => $index + 1,
                'datetime' => $match[1],
                'environment' => $match[2],
                'level' => strtoupper($match[3]),
                'message' => trim($match[4]),
                'level_class' => $this->getLevelClass($match[3]),
            ];
        }

        // Return in reverse order (newest first)
        return array_reverse($entries);
    }

    /**
     * Get Bootstrap class for log level
     */
    private function getLevelClass($level)
    {
        $level = strtolower($level);
        
        return match($level) {
            'emergency', 'alert', 'critical', 'error' => 'danger',
            'warning' => 'warning',
            'notice', 'info' => 'info',
            'debug' => 'secondary',
            default => 'secondary',
        };
    }

    /**
     * Format file size to human readable
     */
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}
