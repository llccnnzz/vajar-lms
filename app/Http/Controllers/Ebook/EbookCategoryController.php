<?php

namespace App\Http\Controllers\Ebook;

use App\Http\Controllers\Controller;
use App\Http\Requests\EbookCategoryRequest;
use App\Models\EbookCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EbookCategoryImportTemplate;
use App\Imports\EbookCategoryImport;

class EbookCategoryController extends Controller
{
    public function index()
    {
        $this->authorize('read-ebook-categories');

        $data = [
            'title' => getMenuLabel('kategori-ebook'),
            'mods' => 'ebook_category'
        ];

        return view($this->defaultLayout('ebook.category.index'), $data);
    }

    public function getData()
    {
        $this->authorize('read-ebook-categories');

        return DataTables::of(EbookCategory::orderBy('created_at', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('ebooks_count', function ($data) {
                return $data->ebooks()->count();
            })
            ->addColumn('created_at', function ($data) {
                return $data->created_at->format('d/m/Y H:i');
            })
            ->addColumn('action', function ($data) {
                $actions = '';

                if (auth()->user()->can('update-ebook-categories')) {
                    $actions .= '<a href="' . route('ebook-categories.edit', $data->hashid) . '" class="btn btn-sm btn-warning" data-toggle="ajax">
                        <i class="mdi mdi-pencil"></i> Edit
                    </a> ';
                }

                if (auth()->user()->can('delete-ebook-categories')) {
                    $actions .= '<a href="' . route('ebook-categories.delete', $data->hashid) . '" class="btn btn-sm btn-danger btn-delete" data-name="' . $data->name . '">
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
        $this->authorize('create-ebook-categories');

        $data = [
            'title' => 'Tambah ' . getMenuLabel('kategori-ebook'),
            'mods' => 'ebook_category',
            'action' => route('ebook-categories.store')
        ];

        return view($this->defaultLayout('ebook.category.create'), $data);
    }

    public function store(EbookCategoryRequest $request)
    {
        $this->authorize('create-ebook-categories');

        EbookCategory::create($request->validated());

        return response()->json(['message' => 'Data telah ditambahkan']);
    }

    public function show(EbookCategory $ebookCategory)
    {
        $this->authorize('read-ebook-categories');

        $data = [
            'title' => 'Detail Kategori E-Book',
            'ebookCategory' => $ebookCategory
        ];

        return view($this->defaultLayout('ebook.category.show'), $data);
    }

    public function edit(EbookCategory $ebookCategory)
    {
        $this->authorize('update-ebook-categories');

        $data = [
            'title' => 'Edit ' . getMenuLabel('kategori-ebook'),
            'ebookCategory' => $ebookCategory,
            'action' => route('ebook-categories.update', $ebookCategory->hashid)
        ];

        return view($this->defaultLayout('ebook.category.edit'), $data);
    }

    public function update(EbookCategoryRequest $request, EbookCategory $ebookCategory)
    {
        $this->authorize('update-ebook-categories');

        $ebookCategory->update($request->validated());

        return response()->json(['message' => 'Data telah diperbarui']);
    }

    public function destroy(EbookCategory $ebookCategory)
    {
        $this->authorize('delete-ebook-categories');

        $ebookCategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori e-book telah dihapus'
        ]);
    }

    public function downloadTemplate()
    {
        $this->authorize('read-ebook-categories');

        return Excel::download(new EbookCategoryImportTemplate, 'Template Import Kategori E-Book.xlsx');
    }

    public function import(Request $request)
    {
        $this->authorize('create-ebook-categories');

        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx'
        ]);

        Excel::import(new EbookCategoryImport, $request->file('file'));

        return response()->json(['message' => 'Import data berhasil']);
    }
}
