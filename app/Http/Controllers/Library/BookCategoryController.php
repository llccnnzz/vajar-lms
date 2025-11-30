<?php

namespace App\Http\Controllers\Library;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookCategoryRequest;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookCategoryImportTemplate;
use App\Imports\BookCategoryImport;

class BookCategoryController extends Controller
{
    public function index()
    {
        $this->authorize('read-book-categories');

        $data = [
            'title' => getMenuLabel('kategori-buku'),
            'mods' => 'book_category'
        ];

        return view($this->defaultLayout('library.book-category.index'), $data);
    }

    public function getData()
    {
        $this->authorize('read-book-categories');

        return DataTables::of(BookCategory::orderBy('created_at', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('books_count', function ($data) {
                return $data->books()->count();
            })
            ->addColumn('created_at', function ($data) {
                return $data->created_at->format('d/m/Y H:i');
            })
            ->addColumn('action', function ($data) {
                $actions = '';

                if (auth()->user()->can('update-book-categories')) {
                    $actions .= '<a href="' . route('book-categories.edit', $data->hashid) . '" class="btn btn-sm btn-warning" data-toggle="ajax">
                        <i class="mdi mdi-pencil"></i> Edit
                    </a> ';
                }

                if (auth()->user()->can('delete-book-categories')) {
                    $actions .= '<a href="' . route('book-categories.delete', $data->hashid) . '" class="btn btn-sm btn-danger btn-delete" data-name="' . $data->name . '">
                        <i class="mdi mdi-delete"></i> Hapus
                    </a>';
                }

                return $actions;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        $this->authorize('create-book-categories');

        $data = [
            'title' => 'Tambah ' . getMenuLabel('kategori-buku'),
            'mods' => 'book_category',
            'action' => route('book-categories.store')
        ];

        return view($this->defaultLayout('library.book-category.create'), $data);
    }

    public function store(BookCategoryRequest $request)
    {
        $this->authorize('create-book-categories');

        BookCategory::create($request->validated());

        return response()->json(['message' => 'Data telah ditambahkan']);
    }

    public function show(BookCategory $bookCategory)
    {
        $this->authorize('read-book-categories');

        $data = [
            'title' => 'Detail Kategori Buku',
            'bookCategory' => $bookCategory
        ];

        return view($this->defaultLayout('library.book-category.show'), $data);
    }

    public function edit(BookCategory $bookCategory)
    {
        $this->authorize('update-book-categories');

        $data = [
            'title' => 'Edit ' . getMenuLabel('kategori-buku'),
            'bookCategory' => $bookCategory,
            'action' => route('book-categories.update', $bookCategory->hashid)
        ];

        return view($this->defaultLayout('library.book-category.edit'), $data);
    }

    public function update(BookCategoryRequest $request, BookCategory $bookCategory)
    {
        $this->authorize('update-book-categories');

        $bookCategory->update($request->validated());

        return response()->json(['message' => 'Data telah diperbarui']);
    }

    public function destroy(BookCategory $bookCategory)
    {
        $this->authorize('delete-book-categories');

        $bookCategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori buku telah dihapus'
        ]);
    }

    public function downloadTemplate()
    {
        $this->authorize('read-book-categories');

        return Excel::download(new BookCategoryImportTemplate, 'Template Import Kategori Buku.xlsx');
    }

    public function import(Request $request)
    {
        $this->authorize('create-book-categories');

        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx'
        ]);

        Excel::import(new BookCategoryImport, $request->file('file'));

        return response()->json(['message' => 'Import data berhasil']);
    }
}
