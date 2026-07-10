<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CategoriesController extends Controller
{
    public function index()
    {
        return view('categories.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = Category::query()
            ->when(!empty($kode), function ($query) use ($kode) {
                return $query->where('kode', $kode);
            })
            ->when(!empty($nama), function ($query) use ($nama) {
                return $query->where('nama', 'LIKE', '%' . $nama . '%');
            })
            ->withCount('masterItems')
            ->orderBy('id')
            ->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = Category::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('categories.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = Category::where('kode', $kode)
            ->with('masterItems')
            ->firstOrFail();
        
        return view('categories.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        // Validate request
        $validated = $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|string',
        ]);

        if ($method == 'new') {
            $data_item = new Category();
        } else {
            $data_item = Category::find($id);
        }

        $data_item->nama = $validated['nama'];
        $data_item->kode = $validated['kode'];
        $data_item->save();

        return redirect('categories');
    }

    public function delete($id)
    {
        Category::find($id)->delete();
        return redirect('categories');
    }

    public function downloadPdf($kode)
    {
        $category = Category::where('kode', $kode)
            ->with('masterItems')
            ->firstOrFail();

        $pdf = Pdf::loadView('categories.pdf.index', [
            'category' => $category,
            'printed_at' => now()->format('d-m-Y H:i:s')
        ]);

        return $pdf->download('Kategori_' . $category->kode . '_' . now()->format('Y-m-d_His') . '.pdf');
    }
}
