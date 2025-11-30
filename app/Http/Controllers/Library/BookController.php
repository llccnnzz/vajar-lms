<?php

namespace App\Http\Controllers\Library;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookImportTemplate;
use App\Imports\BookImport;

class BookController extends Controller
{
    public function index()
    {
        $this->authorize('read-books');

        $data = [
            'title' => getMenuLabel('buku'),
            'mods' => 'book'
        ];

        return view($this->defaultLayout('library.book.index'), $data);
    }

    public function getData()
    {
        $this->authorize('read-books');

        return DataTables::of(Book::with('bookCategory')->orderBy('created_at', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('cover_image', function ($data) {
                if ($data->cover_image) {
                    return asset('storage/' . $data->cover_image);
                }
                return null;
            })
            ->addColumn('book_category.name', function ($data) {
                return $data->bookCategory->name;
            })
            ->addColumn('isbn', function ($data) {
                return $data->isbn ?? '-';
            })
            ->addColumn('stock_quantity', function ($data) {
                return $data->stock_quantity;
            })
            ->addColumn('available_quantity', function ($data) {
                return $data->available_quantity;
            })
            ->addColumn('created_at', function ($data) {
                return $data->created_at->format('d/m/Y H:i');
            })
            ->addColumn('action', function ($data) {
                $actions = '';

                if (auth()->user()->can('read-books')) {
                    $actions .= '<a href="' . route('books.show', $data->hashid) . '" class="btn btn-sm btn-info" data-toggle="ajax">
                        <i class="mdi mdi-eye"></i> Lihat
                    </a> ';
                }

                if (auth()->user()->can('update-books')) {
                    $actions .= '<a href="' . route('books.edit', $data->hashid) . '" class="btn btn-sm btn-warning" data-toggle="ajax">
                        <i class="mdi mdi-pencil"></i> Edit
                    </a> ';
                }

                if (auth()->user()->can('delete-books')) {
                    $actions .= '<a href="' . route('books.delete', $data->hashid) . '" class="btn btn-sm btn-danger btn-delete" data-title="' . $data->title . '">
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
        $this->authorize('create-books');

        $data = [
            'title' => 'Tambah ' . getMenuLabel('buku'),
            'mods' => 'book',
            'action' => route('books.store'),
            'bookCategories' => BookCategory::all()
        ];

        return view($this->defaultLayout('library.book.create'), $data);
    }

    public function store(BookRequest $request)
    {
        $this->authorize('create-books');

        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $fileName = 'book_' . time() . '_' . rand(0, 999999999) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/books', $fileName);
            $data['cover_image'] = 'books/' . $fileName;
        }

        $book = Book::create($data);

        // Set available_quantity sama dengan stock_quantity
        $book->available_quantity = $book->stock_quantity;
        $book->save();

        return response()->json(['message' => 'Data telah ditambahkan']);
    }

    public function show(Book $book)
    {
        $this->authorize('read-books');

        $book->load('bookCategory');

        $data = [
            'title' => 'Detail Buku',
            'book' => $book
        ];

        return view($this->defaultLayout('library.book.show'), $data);
    }

    public function edit(Book $book)
    {
        $this->authorize('update-books');

        $data = [
            'title' => 'Edit ' . getMenuLabel('buku'),
            'book' => $book,
            'action' => route('books.update', $book->hashid),
            'bookCategories' => BookCategory::all()
        ];

        return view($this->defaultLayout('library.book.edit'), $data);
    }

    public function update(BookRequest $request, Book $book)
    {
        $this->authorize('update-books');

        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            // Delete old image
            if ($book->cover_image && Storage::exists('public/' . $book->cover_image)) {
                Storage::delete('public/' . $book->cover_image);
            }

            $file = $request->file('cover_image');
            $fileName = 'book_' . time() . '_' . rand(0, 999999999) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/books', $fileName);
            $data['cover_image'] = 'books/' . $fileName;
        }

        $book->update($data);

        return response()->json(['message' => 'Data telah diperbarui']);
    }

    public function destroy(Book $book)
    {
        $this->authorize('delete-books');

        // Delete cover image if exists
        if ($book->cover_image && Storage::exists('public/' . $book->cover_image)) {
            Storage::delete('public/' . $book->cover_image);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku telah dihapus'
        ]);
    }

    public function downloadTemplate()
    {
        $this->authorize('read-books');

        return Excel::download(new BookImportTemplate, 'Template Import Buku.xlsx');
    }

    public function import(Request $request)
    {
        $this->authorize('create-books');

        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx'
        ]);

        Excel::import(new BookImport, $request->file('file'));

        return response()->json(['message' => 'Import data berhasil']);
    }
}
