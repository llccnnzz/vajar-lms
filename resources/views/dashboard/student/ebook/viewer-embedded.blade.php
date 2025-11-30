@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('student.ebook.my-access') }}" data-toggle="ajax">Akses E-Book Saya</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    {{ $ebook->title }}
@endsection

@section('content')
    <div class="container-fluid">
        <!-- E-Book Info Card -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                @if($ebook->cover_image)
                                    <img src="{{ asset('storage/' . $ebook->cover_image) }}" class="img-fluid rounded shadow-sm" style="max-height: 150px;">
                                @else
                                    <div class="bg-gradient-primary d-flex align-items-center justify-content-center rounded shadow-sm" style="height: 150px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                        <i class="mdi mdi-book text-white" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <h4 class="mb-2">{{ $ebook->title }}</h4>
                                <p class="text-muted mb-1">
                                    <i class="mdi mdi-account"></i> <strong>Penulis:</strong> {{ $ebook->author ?? '-' }} | 
                                    <i class="mdi mdi-domain"></i> <strong>Penerbit:</strong> {{ $ebook->publisher ?? '-' }} |
                                    <i class="mdi mdi-calendar"></i> {{ $ebook->publication_year ?? '-' }}
                                </p>
                                <p class="mb-1">
                                    <span class="badge bg-primary">{{ $ebook->ebookCategory->name ?? '-' }}</span>
                                    <span class="badge bg-danger">{{ strtoupper($ebook->file_format ?? 'PDF') }}</span>
                                    <span class="badge bg-info">{{ $ebook->total_pages ?? 'N/A' }} Halaman</span>
                                </p>
                                <p class="mb-0 text-muted small">
                                    <i class="mdi mdi-clock-outline"></i> Akses berlaku sampai: <strong>{{ $access->expiry_date->format('d/m/Y H:i') }}</strong>
                                </p>
                            </div>
                            <div class="col-md-3 text-end">
                                <a href="{{ route('student.ebook.my-access') }}" class="btn btn-secondary waves-effect" data-toggle="ajax">
                                    <i class="mdi mdi-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PDF Viewer Card -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" style="padding: 0;">
                        <div id="pdf-viewer-container" style="width: 100%; height: 800px; position: relative; background: #525659; overflow-y: auto; overflow-x: hidden;">
                            <div id="pdf-pages-container" style="width: 100%; padding: 20px 0;"></div>
                            
                            <!-- Search Bar -->
                            <div id="pdf-search-bar" style="position: fixed; top: 80px; right: 20px; background: white; padding: 10px; border-radius: 5px; z-index: 1001; display: none; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                                <div class="input-group input-group-sm">
                                    <input type="text" id="pdf-search-input" class="form-control" placeholder="Cari teks..." style="width: 200px;">
                                    <button id="pdf-search-prev" class="btn btn-outline-secondary" type="button" title="Hasil sebelumnya">
                                        <i class="mdi mdi-chevron-up"></i>
                                    </button>
                                    <button id="pdf-search-next" class="btn btn-outline-secondary" type="button" title="Hasil berikutnya">
                                        <i class="mdi mdi-chevron-down"></i>
                                    </button>
                                    <button id="pdf-search-close" class="btn btn-outline-secondary" type="button" title="Tutup">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                </div>
                                <small id="pdf-search-status" class="text-muted" style="display: block; margin-top: 5px;"></small>
                            </div>
                            
                            <!-- Controls -->
                            <div id="pdf-controls" style="position: fixed; bottom: 20px; right: 20px; background: rgba(0,0,0,0.8); padding: 12px; border-radius: 8px; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.5);">
                                <div class="btn-group" role="group">
                                    <button id="zoom-out" class="btn btn-sm btn-light waves-effect" type="button" title="Zoom Out">
                                        <i class="mdi mdi-minus"></i>
                                    </button>
                                    <button id="zoom-reset" class="btn btn-sm btn-light waves-effect" type="button" title="Reset Zoom (100%)">
                                        <i class="mdi mdi-magnify"></i> <span id="zoom-level">100%</span>
                                    </button>
                                    <button id="zoom-in" class="btn btn-sm btn-light waves-effect" type="button" title="Zoom In">
                                        <i class="mdi mdi-plus"></i>
                                    </button>
                                </div>
                                <button id="pdf-search-toggle" class="btn btn-sm btn-info waves-effect ms-2" type="button" title="Cari teks">
                                    <i class="mdi mdi-magnify"></i> Cari
                                </button>
                            </div>
                            
                            <div id="pdf-loading" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center; z-index: 5;">
                                <div class="spinner-border" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2">Memuat PDF...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('_js')
<script>
// Dynamic load PDF.js library for AJAX page loading compatibility
(function() {
    console.log('Loading PDF.js library...');
    
    // Check if already loaded
    if (typeof pdfjsLib !== 'undefined') {
        console.log('PDF.js already loaded');
        initPdfViewer();
        return;
    }
    
    // Load PDF.js dynamically
    const script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
    script.async = true;
    
    script.onload = function() {
        console.log('PDF.js loaded successfully');
        initPdfViewer();
    };
    
    script.onerror = function() {
        console.error('Failed to load PDF.js library');
        const loadingEl = document.getElementById('pdf-loading');
        if (loadingEl) {
            loadingEl.innerHTML = '<div class="text-danger"><i class="mdi mdi-alert-circle"></i><p class="mt-2">Gagal memuat library PDF viewer</p></div>';
        }
    };
    
    document.head.appendChild(script);
})();

function initPdfViewer() {
    console.log('Initializing PDF viewer');
    
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    
let pdfDoc = null;
let scale = 1.0;
const pagesContainer = document.getElementById('pdf-pages-container');

// Disable right-click context menu
document.getElementById('pdf-viewer-container').addEventListener('contextmenu', function(e) {
    e.preventDefault();
    return false;
});

// Disable keyboard shortcuts for print/save
document.addEventListener('keydown', function(e) {
    // Disable Ctrl+P (print)
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        e.preventDefault();
        return false;
    }
    // Disable Ctrl+S (save)
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        return false;
    }
});

// Render all pages continuously
function renderAllPages() {
    console.log('Rendering all pages at scale:', scale);
    pagesContainer.innerHTML = ''; // Clear container
    
    const maxWidth = pagesContainer.clientWidth - 40; // Leave some margin
    
    for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
        // Create canvas for each page
        const pageWrapper = document.createElement('div');
        pageWrapper.className = 'pdf-page-wrapper';
        pageWrapper.style.cssText = 'margin: 10px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.3); background: white; display: flex; justify-content: center;';
        
        const canvas = document.createElement('canvas');
        canvas.id = 'pdf-page-' + pageNum;
        canvas.className = 'pdf-page-canvas';
        
        pageWrapper.appendChild(canvas);
        pagesContainer.appendChild(pageWrapper);
        
        // Render page
        renderPage(pageNum, canvas, maxWidth);
    }
}

function renderPage(pageNum, canvas, maxWidth) {
    pdfDoc.getPage(pageNum).then(function(page) {
        // Get page dimensions at scale 1.0 first
        const baseViewport = page.getViewport({scale: 1.0});
        
        // Calculate scale to fit width if needed
        let renderScale = scale;
        const scaledWidth = baseViewport.width * renderScale;
        
        // If too wide, scale down to fit
        if (scaledWidth > maxWidth) {
            renderScale = maxWidth / baseViewport.width;
        }
        
        // Get final viewport with calculated scale
        const viewport = page.getViewport({scale: renderScale});
        const ctx = canvas.getContext('2d');
        
        // Set actual canvas size (not CSS)
        canvas.height = viewport.height;
        canvas.width = viewport.width;
        
        // Clear previous render
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        const renderContext = {
            canvasContext: ctx,
            viewport: viewport
        };
        
        const renderTask = page.render(renderContext);
        renderTask.promise.then(function() {
            console.log('Page', pageNum, 'rendered at scale', renderScale);
        }).catch(function(error) {
            console.error('Error rendering page', pageNum, ':', error);
        });
    });
}

function updateZoomDisplay() {
    const zoomPercent = Math.round(scale * 100);
    document.getElementById('zoom-level').textContent = zoomPercent + '%';
}

function zoomIn() {
    scale += 0.2;
    if (scale > 3.0) scale = 3.0;
    updateZoomDisplay();
    renderAllPages();
}

function zoomOut() {
    scale -= 0.2;
    if (scale < 0.5) scale = 0.5;
    updateZoomDisplay();
    renderAllPages();
}

function zoomReset() {
    scale = 1.0;
    updateZoomDisplay();
    renderAllPages();
}

// Search functionality
let searchResults = [];
let currentSearchIndex = -1;

function toggleSearch() {
    const searchBar = document.getElementById('pdf-search-bar');
    if (searchBar.style.display === 'none') {
        searchBar.style.display = 'block';
        document.getElementById('pdf-search-input').focus();
    } else {
        searchBar.style.display = 'none';
        clearSearch();
    }
}

async function searchPDF(query) {
    if (!query || !pdfDoc) {
        console.log('No query or PDF document');
        return;
    }
    
    console.log('Searching for:', query);
    searchResults = [];
    currentSearchIndex = -1;
    
    const statusEl = document.getElementById('pdf-search-status');
    statusEl.textContent = 'Mencari...';
    
    // Normalize search term: lowercase, remove extra spaces, normalize punctuation
    const searchTerm = query.toLowerCase().trim().replace(/\s+/g, ' ');
    
    try {
        // Search through all pages
        for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
            const page = await pdfDoc.getPage(pageNum);
            const textContent = await page.getTextContent();
            
            // Combine all text items with space, normalize spaces and newlines
            let pageText = textContent.items
                .map(item => item.str)
                .join(' ')
                .toLowerCase()
                .replace(/\s+/g, ' ') // Normalize multiple spaces
                .replace(/\n+/g, ' '); // Replace newlines with space
            
            console.log('Page', pageNum, 'sample text:', pageText.substring(0, 200));
            
            // Check if search term exists in page
            // Use includes for exact substring match
            if (pageText.includes(searchTerm)) {
                searchResults.push(pageNum);
                console.log('Found "' + searchTerm + '" on page:', pageNum);
            } else {
                // Try word-by-word search for partial matches
                const searchWords = searchTerm.split(' ');
                const allWordsFound = searchWords.every(word => 
                    word.length >= 3 && pageText.includes(word)
                );
                
                if (allWordsFound && searchWords.length > 1) {
                    searchResults.push(pageNum);
                    console.log('Found partial match on page:', pageNum);
                }
            }
        }
        
        console.log('Search results:', searchResults);
        
        if (searchResults.length > 0) {
            statusEl.textContent = `Ditemukan di ${searchResults.length} halaman`;
            currentSearchIndex = 0;
            scrollToSearchResult(0);
        } else {
            statusEl.textContent = 'Tidak ditemukan (periksa ejaan)';
        }
    } catch (error) {
        console.error('Search error:', error);
        statusEl.textContent = 'Error saat mencari';
    }
}

function scrollToSearchResult(index) {
    if (index < 0 || index >= searchResults.length) return;
    
    const pageNum = searchResults[index];
    const canvas = document.getElementById('pdf-page-' + pageNum);
    if (canvas) {
        canvas.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function searchNext() {
    if (searchResults.length === 0) return;
    currentSearchIndex = (currentSearchIndex + 1) % searchResults.length;
    scrollToSearchResult(currentSearchIndex);
    updateSearchStatus();
}

function searchPrev() {
    if (searchResults.length === 0) return;
    currentSearchIndex = (currentSearchIndex - 1 + searchResults.length) % searchResults.length;
    scrollToSearchResult(currentSearchIndex);
    updateSearchStatus();
}

function updateSearchStatus() {
    if (searchResults.length > 0) {
        document.getElementById('pdf-search-status').textContent = 
            `Hasil ${currentSearchIndex + 1} dari ${searchResults.length}`;
    }
}

function clearSearch() {
    searchResults = [];
    currentSearchIndex = -1;
    document.getElementById('pdf-search-input').value = '';
    document.getElementById('pdf-search-status').textContent = '';
}

// Event listeners
document.getElementById('zoom-in').addEventListener('click', function(e) {
    e.preventDefault();
    console.log('Zoom in clicked');
    zoomIn();
});

document.getElementById('zoom-out').addEventListener('click', function(e) {
    e.preventDefault();
    console.log('Zoom out clicked');
    zoomOut();
});

document.getElementById('zoom-reset').addEventListener('click', function(e) {
    e.preventDefault();
    console.log('Zoom reset clicked');
    zoomReset();
});

document.getElementById('pdf-search-toggle').addEventListener('click', function(e) {
    e.preventDefault();
    toggleSearch();
});

document.getElementById('pdf-search-close').addEventListener('click', function(e) {
    e.preventDefault();
    toggleSearch();
});

document.getElementById('pdf-search-input').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') {
        searchPDF(this.value);
    }
});

document.getElementById('pdf-search-next').addEventListener('click', function(e) {
    e.preventDefault();
    searchNext();
});

document.getElementById('pdf-search-prev').addEventListener('click', function(e) {
    e.preventDefault();
    searchPrev();
});

// Load PDF
console.log('Loading PDF from:', '{{ route("student.ebook.stream", $access->hashid) }}');

fetch('{{ route("student.ebook.stream", $access->hashid) }}', {
    method: 'GET',
    headers: {
        'Accept': 'application/pdf'
    },
    credentials: 'same-origin'
})
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.statusText);
        }
        
        return response.arrayBuffer();
    })
    .then(data => {
        console.log('PDF data received, size:', data.byteLength, 'bytes');
        
        return pdfjsLib.getDocument({data: data}).promise;
    })
    .then(function(pdfDoc_) {
        console.log('PDF loaded successfully, pages:', pdfDoc_.numPages);
        pdfDoc = pdfDoc_;
        document.getElementById('pdf-loading').style.display = 'none';
        updateZoomDisplay();
        renderAllPages();
    })
    .catch(function(error) {
        console.error('Error loading PDF:', error);
        document.getElementById('pdf-loading').innerHTML = '<div class="text-danger"><i class="mdi mdi-alert-circle"></i><p class="mt-2">Gagal memuat PDF: ' + error.message + '</p></div>';
    });

// Check access periodically
let accessCheckInterval = setInterval(function() {
    $.ajax({
        url: '{{ route("student.ebook.check-access", $access->hashid) }}',
        type: 'GET',
        success: function(response) {
            if (!response.access) {
                clearInterval(accessCheckInterval);
                Swal.fire({
                    icon: 'warning',
                    title: 'Akses Berakhir',
                    text: 'Akses Anda ke e-book ini telah berakhir',
                    confirmButtonText: 'OK'
                }).then(function() {
                    window.location.href = '{{ route("student.ebook.my-access") }}';
                });
            }
        }
    });
}, 60000); // Check every minute

} // End initPdfViewer
</script>
@endsection
