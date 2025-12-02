<?php

namespace App\Http\Controllers\Ebook;

use App\Http\Controllers\Controller;
use App\Http\Requests\EbookRequest;
use App\Models\Ebook;
use App\Models\EbookCategory;
use App\Models\EbookSetting;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EbookImportTemplate;
use App\Imports\EbookImport;

class EbookController extends Controller
{
    public function index()
    {
        $this->authorize('read-ebooks');

        $data = [
            'title' => getMenuLabel('ebook'),
            'mods' => 'ebook'
        ];

        return view($this->defaultLayout('ebook.ebook.index'), $data);
    }

    public function getData()
    {
        $this->authorize('read-ebooks');

        return DataTables::of(Ebook::with('ebookCategory')->orderBy('created_at', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('cover', function ($data) {
                if ($data->cover_image) {
                    return '<img src="' . asset('storage/' . $data->cover_image) . '" class="rounded" style="width: 50px; height: 70px; object-fit: cover;">';
                }
                return '<div class="bg-gradient-primary d-flex align-items-center justify-content-center rounded" style="width: 50px; height: 70px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="mdi mdi-book text-white" style="font-size: 1.5rem;"></i>
                </div>';
            })
            ->addColumn('ebook_category.name', function ($data) {
                return $data->ebookCategory->name;
            })
            ->addColumn('isbn', function ($data) {
                return $data->isbn ?? '-';
            })
            ->addColumn('file_format', function ($data) {
                $colors = ['pdf' => 'danger', 'epub' => 'success', 'mobi' => 'warning'];
                $color = $colors[strtolower($data->file_format)] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . strtoupper($data->file_format) . '</span>';
            })
            ->addColumn('file_size', function ($data) {
                return number_format($data->file_size, 2) . ' MB';
            })
            ->addColumn('action', function ($data) {
                $actions = '';

                if (auth()->user()->can('read-ebooks')) {
                    $actions .= '<a href="' . route('ebooks.show', $data->hashid) . '" class="btn btn-sm btn-info" data-toggle="ajax">
                        <i class="mdi mdi-eye"></i> Lihat
                    </a> ';
                }

                if (auth()->user()->can('update-ebooks')) {
                    $actions .= '<a href="' . route('ebooks.edit', $data->hashid) . '" class="btn btn-sm btn-warning" data-toggle="ajax">
                        <i class="mdi mdi-pencil"></i> Edit
                    </a> ';
                    
                    $actions .= '<button type="button" class="btn btn-sm btn-success btn-upload-file" 
                        data-ebook-id="' . $data->hashid . '" 
                        data-ebook-title="' . htmlspecialchars($data->title, ENT_QUOTES) . '">
                        <i class="mdi mdi-file-upload"></i> Upload File
                    </button> ';
                }

                if (auth()->user()->can('delete-ebooks')) {
                    $actions .= '<a href="' . route('ebooks.delete', $data->hashid) . '" class="btn btn-sm btn-danger btn-delete" data-title="' . $data->title . '">
                        <i class="mdi mdi-delete"></i> Hapus
                    </a>';
                }

                return $actions;
            })
            ->rawColumns(['cover', 'file_format', 'action'])
            ->make(true);
    }

    public function create()
    {
        $this->authorize('create-ebooks');

        $data = [
            'title' => 'Tambah ' . getMenuLabel('ebook'),
            'mods' => 'ebook',
            'action' => route('ebooks.store'),
            'ebookCategories' => EbookCategory::all()
        ];

        return view($this->defaultLayout('ebook.ebook.create'), $data);
    }

    public function store(EbookRequest $request)
    {
        $this->authorize('create-ebooks');

        $data = $request->validated();

        $pdfFileName = null;
        $generateCoverFromPdf = false;

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $fileName = 'ebook_cover_' . time() . '_' . rand(0, 999999999) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/ebooks/covers', $fileName);
            $data['cover_image'] = 'ebooks/covers/' . $fileName;
        } else {
            // If no cover uploaded, we'll generate from PDF later
            $generateCoverFromPdf = true;
        }

        // Handle ebook file upload (PDF only)
        if ($request->hasFile('ebook_file')) {
            $file = $request->file('ebook_file');
            
            // Validate file size
            $settings = EbookSetting::first();
            $maxSize = $settings ? $settings->max_file_size_mb : 50;
            if ($file->getSize() / 1024 / 1024 > $maxSize) {
                return response()->json([
                    'success' => false,
                    'message' => "Ukuran file melebihi batas maksimal {$maxSize}MB"
                ], 422);
            }
            
            // Store file in private storage
            $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('ebooks', $fileName, 'local');
            
            $pdfFileName = $fileName;
            $data['file_path'] = $fileName;
            $data['file_format'] = $file->getClientOriginalExtension();
            $data['file_size'] = round($file->getSize() / 1024 / 1024, 2); // Convert to MB
            
            // Auto-calculate total pages for PDF
            if (strtolower($file->getClientOriginalExtension()) === 'pdf') {
                try {
                    $fullPath = storage_path('app/ebooks/' . $fileName);
                    $imagick = new \Imagick();
                    $imagick->pingImage($fullPath);
                    $data['total_pages'] = $imagick->getNumberImages();
                    $imagick->clear();
                } catch (\Exception $e) {
                    // If page count fails, leave it null
                    $data['total_pages'] = null;
                }
            }
        }

        // Auto-generate cover from PDF first page if no cover uploaded
        if ($generateCoverFromPdf && $pdfFileName && strtolower(pathinfo($pdfFileName, PATHINFO_EXTENSION)) === 'pdf') {
            try {
                $pdfPath = storage_path('app/ebooks/' . $pdfFileName);
                $coverFileName = 'ebook_cover_' . time() . '_' . rand(0, 999999999) . '.jpg';
                $coverPath = storage_path('app/public/ebooks/covers/' . $coverFileName);
                
                // Ensure directory exists
                if (!file_exists(dirname($coverPath))) {
                    mkdir(dirname($coverPath), 0755, true);
                }
                
                // Generate cover from first page with better color handling
                $imagick = new \Imagick();
                $imagick->setResolution(150, 150);
                $imagick->readImage($pdfPath . '[0]'); // First page only
                
                // Flatten alpha channel (fix transparency/black background)
                $imagick->setImageAlphaChannel(\Imagick::ALPHACHANNEL_REMOVE);
                
                // Set white background for transparent areas
                $imagick->setImageBackgroundColor('white');
                $imagick = $imagick->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
                
                // Force RGB color space
                $imagick->transformImageColorspace(\Imagick::COLORSPACE_SRGB);
                
                // Set format and compression
                $imagick->setImageFormat('jpg');
                $imagick->setImageCompression(\Imagick::COMPRESSION_JPEG);
                $imagick->setImageCompressionQuality(85);
                
                // Resize to reasonable cover size
                $imagick->thumbnailImage(600, 0); // Width 600px, auto height
                
                $imagick->writeImage($coverPath);
                $imagick->clear();
                
                $data['cover_image'] = 'ebooks/covers/' . $coverFileName;
            } catch (\Exception $e) {
                // If cover generation fails, continue without cover
                \Log::warning('Failed to generate cover from PDF', ['error' => $e->getMessage(), 'pdf' => $pdfFileName]);
            }
        }

        Ebook::create($data);

        return response()->json([
            'success' => true,
            'message' => 'E-book berhasil ditambahkan'
        ]);
    }

    public function show(Ebook $ebook)
    {
        $this->authorize('read-ebooks');

        $ebook->load('ebookCategory');

        $data = [
            'title' => 'Detail E-Book',
            'ebook' => $ebook
        ];

        return view($this->defaultLayout('ebook.ebook.show'), $data);
    }

    public function view(Ebook $ebook)
    {
        $this->authorize('read-ebooks');

        $filePath = storage_path('app/ebooks/' . $ebook->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        $mimeTypes = [
            'pdf' => 'application/pdf',
            'epub' => 'application/epub+zip',
            'mobi' => 'application/x-mobipocket-ebook'
        ];

        $mimeType = $mimeTypes[strtolower($ebook->file_format)] ?? 'application/octet-stream';

        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $ebook->title . '.' . $ebook->file_format . '"'
        ]);
    }

    public function updatePages(Ebook $ebook)
    {
        $this->authorize('update-ebooks');

        $totalPages = request('total_pages');
        
        if ($totalPages) {
            $ebook->update(['total_pages' => $totalPages]);
            return response()->json(['success' => true, 'total_pages' => $totalPages]);
        }

        return response()->json(['success' => false], 422);
    }

    public function edit(Ebook $ebook)
    {
        $this->authorize('update-ebooks');

        $data = [
            'title' => 'Edit ' . getMenuLabel('ebook'),
            'ebook' => $ebook,
            'action' => route('ebooks.update', $ebook->hashid),
            'ebookCategories' => EbookCategory::all()
        ];

        return view($this->defaultLayout('ebook.ebook.edit'), $data);
    }

    public function update(EbookRequest $request, Ebook $ebook)
    {
        $this->authorize('update-ebooks');

        $data = $request->validated();
        
        $pdfFileName = null;
        $generateCoverFromPdf = false;

        // Handle cover image update
        if ($request->hasFile('cover_image')) {
            // Delete old cover image
            if ($ebook->cover_image && Storage::exists('public/' . $ebook->cover_image)) {
                Storage::delete('public/' . $ebook->cover_image);
            }

            $file = $request->file('cover_image');
            $fileName = 'ebook_cover_' . time() . '_' . rand(0, 999999999) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/ebooks/covers', $fileName);
            $data['cover_image'] = 'ebooks/covers/' . $fileName;
        } else if ($request->hasFile('ebook_file')) {
            // If no new cover but uploading new PDF, regenerate cover
            $generateCoverFromPdf = true;
        }

        // Handle ebook file update
        if ($request->hasFile('ebook_file')) {
            // Delete old ebook file
            if ($ebook->file_path && Storage::disk('local')->exists('ebooks/' . $ebook->file_path)) {
                Storage::disk('local')->delete('ebooks/' . $ebook->file_path);
            }

            $file = $request->file('ebook_file');
            
            // Validate file size
            $settings = EbookSetting::first();
            $maxSize = $settings ? $settings->max_file_size_mb : 50;
            if ($file->getSize() / 1024 / 1024 > $maxSize) {
                return response()->json([
                    'success' => false,
                    'message' => "Ukuran file melebihi batas maksimal {$maxSize}MB"
                ], 422);
            }
            
            // Store new file
            $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('ebooks', $fileName, 'local');
            
            $pdfFileName = $fileName;
            $data['file_path'] = $fileName;
            $data['file_format'] = $file->getClientOriginalExtension();
            $data['file_size'] = round($file->getSize() / 1024 / 1024, 2);
            
            // Auto-calculate total pages for PDF
            if (strtolower($file->getClientOriginalExtension()) === 'pdf') {
                try {
                    $fullPath = storage_path('app/ebooks/' . $fileName);
                    $imagick = new \Imagick();
                    $imagick->pingImage($fullPath);
                    $data['total_pages'] = $imagick->getNumberImages();
                    $imagick->clear();
                } catch (\Exception $e) {
                    // If page count fails, keep existing value
                }
            }
        }

        // Auto-generate cover from PDF first page if no new cover uploaded
        if ($generateCoverFromPdf && $pdfFileName && strtolower(pathinfo($pdfFileName, PATHINFO_EXTENSION)) === 'pdf') {
            try {
                // Delete old cover if exists
                if ($ebook->cover_image && Storage::exists('public/' . $ebook->cover_image)) {
                    Storage::delete('public/' . $ebook->cover_image);
                }
                
                $pdfPath = storage_path('app/ebooks/' . $pdfFileName);
                $coverFileName = 'ebook_cover_' . time() . '_' . rand(0, 999999999) . '.jpg';
                $coverPath = storage_path('app/public/ebooks/covers/' . $coverFileName);
                
                // Ensure directory exists
                if (!file_exists(dirname($coverPath))) {
                    mkdir(dirname($coverPath), 0755, true);
                }
                
                // Generate cover from first page with better color handling
                $imagick = new \Imagick();
                $imagick->setResolution(150, 150);
                $imagick->readImage($pdfPath . '[0]'); // First page only
                
                // Flatten alpha channel (fix transparency/black background)
                $imagick->setImageAlphaChannel(\Imagick::ALPHACHANNEL_REMOVE);
                
                // Set white background for transparent areas
                $imagick->setImageBackgroundColor('white');
                $imagick = $imagick->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
                
                // Force RGB color space
                $imagick->transformImageColorspace(\Imagick::COLORSPACE_SRGB);
                
                // Set format and compression
                $imagick->setImageFormat('jpg');
                $imagick->setImageCompression(\Imagick::COMPRESSION_JPEG);
                $imagick->setImageCompressionQuality(85);
                
                // Resize to reasonable cover size
                $imagick->thumbnailImage(600, 0); // Width 600px, auto height
                
                $imagick->writeImage($coverPath);
                $imagick->clear();
                
                $data['cover_image'] = 'ebooks/covers/' . $coverFileName;
            } catch (\Exception $e) {
                // If cover generation fails, keep existing cover
                \Log::warning('Failed to generate cover from PDF on update', ['error' => $e->getMessage(), 'pdf' => $pdfFileName]);
            }
        }

        $ebook->update($data);

        return response()->json([
            'success' => true,
            'message' => 'E-book berhasil diperbarui'
        ]);
    }

    public function destroy(Ebook $ebook)
    {
        $this->authorize('delete-ebooks');

        // Delete cover image if exists
        if ($ebook->cover_image && Storage::exists('public/' . $ebook->cover_image)) {
            Storage::delete('public/' . $ebook->cover_image);
        }

        // Delete ebook file if exists
        if ($ebook->file_path && Storage::disk('local')->exists('ebooks/' . $ebook->file_path)) {
            Storage::disk('local')->delete('ebooks/' . $ebook->file_path);
        }

        $ebook->delete();

        return response()->json([
            'success' => true,
            'message' => 'E-book telah dihapus'
        ]);
    }

    public function download(Ebook $ebook)
    {
        $this->authorize('download-ebooks');

        $filePath = storage_path('app/ebooks/' . $ebook->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'File e-book tidak ditemukan');
        }

        return response()->download($filePath, $ebook->title . '.' . $ebook->file_format);
    }

    public function downloadTemplate()
    {
        $this->authorize('read-ebooks');

        return Excel::download(new EbookImportTemplate, 'Template Import E-Book.xlsx');
    }

    public function import(Request $request)
    {
        $this->authorize('create-ebooks');

        $request->validate([
            'excel_file' => 'required|mimes:csv,xls,xlsx|max:10240', // 10MB
            'pdf_files.*' => 'nullable|mimes:pdf|max:51200' // 50MB per file
        ]);

        try {
            \Log::info('Import started', [
                'excel_file' => $request->file('excel_file')->getClientOriginalName(),
                'pdf_files_count' => $request->hasFile('pdf_files') ? count($request->file('pdf_files')) : 0
            ]);

            // 1. Create array of uploaded PDF files (filename => UploadedFile object)
            $uploadedPdfFiles = [];
            if ($request->hasFile('pdf_files')) {
                foreach ($request->file('pdf_files') as $pdfFile) {
                    $uploadedPdfFiles[$pdfFile->getClientOriginalName()] = $pdfFile;
                }
            }
            
            \Log::info('PDF files uploaded', ['files' => array_keys($uploadedPdfFiles)]);

            // 2. Read Excel data
            $excelData = Excel::toArray(new EbookImport, $request->file('excel_file'));
            
            $results = [
                'success' => 0,
                'failed' => 0,
                'errors' => []
            ];

            // Get settings for validation
            $settings = EbookSetting::first();
            $maxSize = $settings ? $settings->max_file_size_mb : 50;

            // 3. Process each row
            foreach ($excelData[0] as $index => $row) {
                try {
                    // Debug log every row
                    \Log::info("Processing row $index", [
                        'title' => $row['title'] ?? 'NULL',
                        'category_id' => $row['ebook_category_id'] ?? 'NULL'
                    ]);
                    
                    // Note: No need to skip header row because WithHeadingRow already handles it
                    // Row 0 is already the first data row, not header
                    
                    // Skip rows without required data
                    if (empty($row['ebook_category_id']) || empty($row['title'])) {
                        \Log::info("Skipping row $index: missing required data", [
                            'category_id' => $row['ebook_category_id'] ?? 'EMPTY',
                            'title' => $row['title'] ?? 'EMPTY'
                        ]);
                        continue;
                    }
                    
                    // Skip instruction rows
                    $title = trim($row['title']);
                    if (preg_match('/^(Instruksi|[0-9]+\.|Gunakan|ISBN|File)/i', $title)) {
                        \Log::info("Skipping row $index: instruction row", ['title' => $title]);
                        continue;
                    }
                    
                    // Prepare ebook data
                    $ebookData = [
                        'ebook_category_id' => $row['ebook_category_id'],
                        'isbn' => $row['isbn'] ?? null,
                        'title' => $row['title'],
                        'author' => $row['author'] ?? null,
                        'publisher' => $row['publisher'] ?? null,
                        'publication_year' => $row['publication_year'] ?? null,
                        'description' => $row['description'] ?? null,
                    ];

                    // 4. Handle PDF file if specified and uploaded
                    $pdfFilename = $row['pdf_filename'] ?? null;
                    
                    if (!empty($pdfFilename) && isset($uploadedPdfFiles[$pdfFilename])) {
                        $pdfFile = $uploadedPdfFiles[$pdfFilename];
                        
                        \Log::info("Processing PDF for row $index", ['pdf' => $pdfFilename]);
                        
                        // Validate file size
                        $fileSizeMB = $pdfFile->getSize() / 1024 / 1024;
                        if ($fileSizeMB > $maxSize) {
                            throw new \Exception("File PDF '$pdfFilename' terlalu besar: " . round($fileSizeMB, 2) . "MB (max: {$maxSize}MB)");
                        }
                        
                        // Store PDF file
                        $fileName = time() . '_' . Str::slug($row['title']) . '_' . uniqid() . '.pdf';
                        $pdfFile->storeAs('ebooks', $fileName, 'local');
                        
                        $ebookData['file_path'] = $fileName;
                        $ebookData['file_format'] = 'pdf';
                        $ebookData['file_size'] = round($fileSizeMB, 2);
                        
                        $fullPath = storage_path('app/ebooks/' . $fileName);
                        
                        // Auto-calculate total pages
                        try {
                            $imagick = new \Imagick();
                            $imagick->pingImage($fullPath);
                            $ebookData['total_pages'] = $imagick->getNumberImages();
                            $imagick->clear();
                            \Log::info("Total pages calculated", ['pages' => $ebookData['total_pages']]);
                        } catch (\Exception $e) {
                            \Log::warning("Failed to calculate pages for row $index", ['error' => $e->getMessage()]);
                        }
                        
                        // Auto-generate cover from PDF first page
                        try {
                            $coverFileName = 'ebook_cover_' . time() . '_' . rand(0, 999999999) . '.jpg';
                            $coverPath = storage_path('app/public/ebooks/covers/' . $coverFileName);
                            
                            // Ensure directory exists
                            if (!file_exists(dirname($coverPath))) {
                                mkdir(dirname($coverPath), 0755, true);
                            }
                            
                            // Generate cover with Imagick
                            $imagick = new \Imagick();
                            $imagick->setResolution(150, 150);
                            $imagick->readImage($fullPath . '[0]'); // First page only
                            
                            // Fix transparency/black background
                            $imagick->setImageAlphaChannel(\Imagick::ALPHACHANNEL_REMOVE);
                            $imagick->setImageBackgroundColor('white');
                            $imagick = $imagick->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
                            $imagick->transformImageColorspace(\Imagick::COLORSPACE_SRGB);
                            
                            // Set format and compression
                            $imagick->setImageFormat('jpg');
                            $imagick->setImageCompression(\Imagick::COMPRESSION_JPEG);
                            $imagick->setImageCompressionQuality(85);
                            $imagick->thumbnailImage(600, 0); // Width 600px
                            
                            $imagick->writeImage($coverPath);
                            $imagick->clear();
                            
                            $ebookData['cover_image'] = 'ebooks/covers/' . $coverFileName;
                            \Log::info("Cover generated for row $index", ['cover' => $coverFileName]);
                        } catch (\Exception $e) {
                            \Log::warning("Failed to generate cover for row $index", ['error' => $e->getMessage()]);
                            // Continue without cover
                        }
                        
                    } elseif (!empty($pdfFilename)) {
                        // PDF filename specified but file not uploaded
                        \Log::warning("PDF file not found for row $index", ['expected' => $pdfFilename]);
                        $results['errors'][] = "Row " . ($index + 1) . " - {$row['title']}: PDF file '$pdfFilename' tidak ditemukan dalam upload";
                    }

                    // Create Ebook record
                    Ebook::create($ebookData);
                    $results['success']++;
                    
                    \Log::info("Ebook created successfully", ['title' => $row['title'], 'row' => $index + 1]);
                    
                } catch (\Exception $e) {
                    $results['failed']++;
                    $errorMsg = "Row " . ($index + 1) . " - " . ($row['title'] ?? 'Unknown') . ": " . $e->getMessage();
                    $results['errors'][] = $errorMsg;
                    \Log::error("Import row failed", ['row' => $index + 1, 'error' => $e->getMessage()]);
                }
            }

            \Log::info('Import completed', $results);

            return response()->json([
                'success' => true,
                'message' => "Import selesai. Sukses: {$results['success']}, Gagal: {$results['failed']}",
                'details' => $results
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Import exception', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Import gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function uploadFile(Request $request, Ebook $ebook)
    {
        \Log::info('=== UPLOAD FILE METHOD CALLED ===');
        \Log::info('Ebook ID: ' . $ebook->id);
        \Log::info('Ebook Title: ' . $ebook->title);
        \Log::info('Request has file: ' . ($request->hasFile('ebook_file') ? 'YES' : 'NO'));
        
        $this->authorize('update-ebooks');

        $request->validate([
            'ebook_file' => 'required|file|mimes:pdf|max:51200' // Max 50MB
        ]);
        
        \Log::info('Validation passed');

        try {
            if ($request->hasFile('ebook_file')) {
                $file = $request->file('ebook_file');
                
                // Validate file size against settings
                $settings = EbookSetting::first();
                $maxSize = $settings ? $settings->max_file_size_mb : 50;
                if ($file->getSize() / 1024 / 1024 > $maxSize) {
                    return response()->json([
                        'success' => false,
                        'message' => "Ukuran file melebihi batas maksimal {$maxSize}MB"
                    ], 422);
                }
                
                // Delete old file if exists
                if ($ebook->file_path && Storage::disk('local')->exists('ebooks/' . $ebook->file_path)) {
                    Storage::disk('local')->delete('ebooks/' . $ebook->file_path);
                }
                
                // Store new file
                $fileName = time() . '_' . Str::slug($ebook->title) . '.' . $file->getClientOriginalExtension();
                $file->storeAs('ebooks', $fileName, 'local');
                
                // Update ebook data
                $ebook->file_path = $fileName;
                $ebook->file_format = $file->getClientOriginalExtension();
                $ebook->file_size = round($file->getSize() / 1024 / 1024, 2);
                
                // Auto-calculate total pages
                try {
                    $fullPath = storage_path('app/ebooks/' . $fileName);
                    $imagick = new \Imagick();
                    $imagick->pingImage($fullPath);
                    $ebook->total_pages = $imagick->getNumberImages();
                    $imagick->clear();
                } catch (\Exception $e) {
                    // If page count fails, keep old value or set null
                }
                
                // Auto-generate cover from new PDF (COPIED FROM STORE METHOD - TESTED & WORKING)
                $coverGenerated = false;
                $coverError = null;
                
                try {
                    // Delete old cover if exists
                    if ($ebook->cover_image && Storage::exists('public/' . $ebook->cover_image)) {
                        Storage::delete('public/' . $ebook->cover_image);
                    }
                    
                    $pdfPath = storage_path('app/ebooks/' . $fileName);
                    $coverFileName = 'ebook_cover_' . time() . '_' . rand(0, 999999999) . '.jpg';
                    $coverPath = storage_path('app/public/ebooks/covers/' . $coverFileName);
                    
                    // Ensure directory exists
                    if (!file_exists(dirname($coverPath))) {
                        mkdir(dirname($coverPath), 0755, true);
                    }
                    
                    // Generate cover from first page with better color handling
                    $imagick = new \Imagick();
                    $imagick->setResolution(150, 150);
                    $imagick->readImage($pdfPath . '[0]'); // First page only
                    
                    // Flatten alpha channel (fix transparency/black background)
                    $imagick->setImageAlphaChannel(\Imagick::ALPHACHANNEL_REMOVE);
                    
                    // Set white background for transparent areas
                    $imagick->setImageBackgroundColor('white');
                    $imagick = $imagick->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
                    
                    // Force RGB color space
                    $imagick->transformImageColorspace(\Imagick::COLORSPACE_SRGB);
                    
                    // Set format and compression
                    $imagick->setImageFormat('jpg');
                    $imagick->setImageCompression(\Imagick::COMPRESSION_JPEG);
                    $imagick->setImageCompressionQuality(85);
                    
                    // Resize to reasonable cover size
                    $imagick->thumbnailImage(600, 0); // Width 600px, auto height
                    
                    $imagick->writeImage($coverPath);
                    $imagick->clear();
                    
                    $ebook->cover_image = 'ebooks/covers/' . $coverFileName;
                    $coverGenerated = true;
                } catch (\Exception $e) {
                    // If cover generation fails, keep old cover
                    $coverError = $e->getMessage();
                    \Log::warning('Failed to generate cover from PDF during upload', ['error' => $e->getMessage(), 'ebook_id' => $ebook->id]);
                }
                
                $ebook->save();
                
                $message = 'File e-book berhasil di-upload';
                if ($coverGenerated) {
                    $message .= ' dan cover otomatis ter-generate';
                } elseif ($coverError) {
                    $message .= ' (cover gagal: ' . $coverError . ')';
                }
                
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'cover_generated' => $coverGenerated,
                    'cover_error' => $coverError
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'File tidak ditemukan'
            ], 422);
            
        } catch (\Exception $e) {
            \Log::error('Upload file error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat upload file: ' . $e->getMessage()
            ], 500);
        }
    }
}
