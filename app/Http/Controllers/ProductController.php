<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

use function Pest\Laravel\delete;

class ProductController extends Controller
{
/**
 * Display a listing of the resource.
 */
public function index(Request $request)
{
    $query = Product::query();

    // SEARCH: filter berdasarkan nama produk
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('product_name', 'like', '%' . $search . '%');
    }
       // Ambil parameter pencarian
        $search = $request->input('search');
        $sort = $request->input('sort');
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        // Query dasar
        $query = Product::query();

        // Jika ada pencarian
        if ($search) {
            $query->where('product_name', 'like', "%{$search}%")
                  ->orWhere('unit', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('information', 'like', "%{$search}%")
                  ->orWhere('producer', 'like', "%{$search}%");
        }

        // Sorting kolom
        $validSort = ['unit', 'type', 'information', 'qty', 'producer'];
        if (in_array($sort, $validSort)) {
            $query->orderBy($sort, $dir);
        } else {
            $query->orderBy('id', 'asc');
        }

        // Pagination
        $data = $query->paginate(5)->appends($request->all());

        // Kirim ke view (nama variabel: $data)
        return view('master-data.product-master.index-product', compact('data'));
}


// PERTEMUAN 9
// public function index(Request $request)
// {
    //     // Query builder untuk model Product
    //     $query = Product::query();

    //     // Cek apakah ada parameter 'search' di request
    //     if ($request->has('search') && $request->search != '') {
    //         // Melakukan pencarian berdasarkan nama produk atau informasi
    //         $search = $request->search;
    //         $query->where(function ($q) use ($search) {
    //             $q->where('product_name', 'like', '%' . $search . '%')
    //               ->orWhere('information', 'like', '%' . $search . '%');
    //         });
    //     }

    //     // Jika tidak ada parameter 'search', langsung ambil produk dengan paginasi
    //     $data = $query->paginate(2);
        
    //     return view("master-data.product-master.index-product", compact('data'));
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master-data.product-master.create-product');
    }

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    $data = $request->validate([
        'unit' => 'required|string',
        'type' => 'required|string',
        'information' => 'nullable|string',
        'qty' => 'required|integer',
        'producer' => 'nullable|string',
    ]);

    try {
        Product::create($data);
        return $request->ajax()
            ? response()->json(['success'=>true,'message'=>'Product berhasil ditambahkan'])
            : redirect()->route('product-index')->with('success','Data berhasil ditambahkan.');
    } catch(\Exception $e) {
        return $request->ajax()
            ? response()->json(['success'=>false,'message'=>'Gagal menambahkan data'],500)
            : back()->withErrors('Gagal menambahkan data.');
    }
}

//PERTEMUAN 8
    // public function store(Request $request)
    // {
    //     // Validasi data yang diterima dari form
    //     $validasi_data   = $request->validate([
    //         'product_name' => 'required|string|max:255',
    //         'unit' => 'required|string|max:50',
    //         'type' => 'required|string|max:100',
    //         'information' => 'nullable|string',
    //         'qty' => 'required|integer|min:0',
    //         'producer' => 'required|string|max:255',
    //     ]);

    //     Product::create($validasi_data);
    //     return redirect()->route('product-create')->with('success', 'Product created successfully.');
    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.detail-product', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        return view('master-data.product-master.edit-product', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|string|max:100',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:0',
            'producer' => 'required|string|max:255',
        ]);

        $product = Product::find($id);
        $product->update([
            'product_name' => $request->product_name,
            'unit' => $request->unit,
            'type' => $request->type,
            'information' => $request->information,
            'qty' => $request->qty,
            'producer' => $request->producer,
        ]);
        return redirect()->back()->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    //     $delete = Product::where('type', 'kue')->delete();

        // if ($deleted) {
        //     return redirect()->back()-> with('success', 'semua produk berhasil dihapus');
        // }
        
        
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            return redirect()->back()->with('success', 'Product deleted successfully.');
        }
        return redirect()->back()->with('error', 'Product tidak ditemukan.');
    }
}