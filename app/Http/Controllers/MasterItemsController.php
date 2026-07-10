<?php



namespace App\Http\Controllers;



use App\Models\MasterItem;

use App\Models\Category;

use App\Exports\MasterItemsExport;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

use Maatwebsite\Excel\Facades\Excel;



class MasterItemsController extends Controller

{

    public function index()

    {

        return view('master_items.index.index');

    }



   public function search(Request $request)
{
    $kode = $request->input('kode');
    $nama = $request->input('nama');
    $hargamin = $request->input('harga_min') ?? $request->input('hargamin');
    $hargamax = $request->input('harga_max') ?? $request->input('hargamax');

    $data_search = MasterItem::query()
        ->when($kode, function ($query, $kode) {
            return $query->where('kode', $kode);
        })
        ->when($nama, function ($query, $nama) {
            return $query->where('nama', 'LIKE', '%' . $nama . '%');
        })
        ->when(($hargamin !== null && $hargamin !== '' && ($hargamax === null || $hargamax === '')), function ($query) use ($hargamin) {
            return $query->where('harga_beli', '>=', $hargamin);
        })
        ->when(($hargamax !== null && $hargamax !== '' && ($hargamin === null || $hargamin === '')), function ($query) use ($hargamax) {
            return $query->where('harga_beli', '<=', $hargamax);
        })
        ->when(($hargamin && $hargamax), function ($query) use ($hargamin, $hargamax) {
            return $query->whereBetween('harga_beli', [$hargamin, $hargamax]);
        })
        ->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto')
        ->orderBy('id')
        ->get();

    return response()->json([
        'status' => 200,
        'data' => $data_search
    ]);
}


    public function formView($method, $id = 0)

    {

        if ($method == 'new') {

            $item = [];

        } else {

            $item = MasterItem::find($id);

        }

        $data['item'] = $item;

        $data['method'] = $method;

        $data['categories'] = Category::orderBy('nama')->get();

        return view('master_items.form.index', $data);

    }



    public function singleView($kode)

    {

        $data['data'] = MasterItem::where('kode', $kode)

            ->with('categories')

            ->firstOrFail();

       

        return view('master_items.single.index', $data);

    }



    public function formSubmit(Request $request, $method, $id = 0)

    {

        // Validate request

        $validated = $request->validate([

            'nama' => 'required|string',

            'harga_beli' => 'required|numeric',

            'laba' => 'required|numeric',

            'supplier' => 'required|string',

            'jenis' => 'required|string',

            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',

            'categories' => 'nullable|array',

            'categories.*' => 'integer|exists:categories,id',

        ]);



        if ($method == 'new') {

            $data_item = new MasterItem();

            $kode = MasterItem::count('id') + 1;

            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

        } else {

            $data_item = MasterItem::find($id);

            $kode = $data_item->kode;

        }



        // Handle file upload

        if ($request->hasFile('foto')) {

            // Delete old file if editing

            if ($method == 'edit' && $data_item->foto && Storage::disk('public')->exists($data_item->foto)) {

                Storage::disk('public')->delete($data_item->foto);

            }



            // Store new file

            $file = $request->file('foto');

            $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs('master-items', $filename, 'public');

            $data_item->foto = $path;

        }



        // Assign form data

        $data_item->nama = $validated['nama'];

        $data_item->harga_beli = $validated['harga_beli'];

        $data_item->laba = $validated['laba'];

        $data_item->kode = $kode;

        $data_item->supplier = $validated['supplier'];

        $data_item->jenis = $validated['jenis'];

        $data_item->save();



        // Sync categories

        $categories = $validated['categories'] ?? [];

        $data_item->categories()->sync($categories);



        return redirect('master-items');

    }



    public function delete($id)

    {

        MasterItem::find($id)->delete();

        return redirect('master-items');

    }



    public function exportExcel()

    {

        $filename = 'Master-Items_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new MasterItemsExport(), $filename);

    }



    public function updateRandomData()

    {

        $data = MasterItem::get();

        foreach($data as $item)

        {

            $kode = $item->id;

            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);



            $item->harga_beli = rand(100,1000000);

            $item->laba = rand(10,99);

            $item->kode = $kode;

            $item->supplier = $this->getRandomSupplier();

            $item->jenis = $this->getRandomJenis();

            $item->save();

        }

    }



    private function getRandomSupplier()

    {

        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];

        $random = rand(0,4);

        return $array[$random];

    }



    private function getRandomJenis()

    {

        $array = ['Obat','Alkes','Matkes','Umum','ATK'];

        $random = rand(0,4);

        return $array[$random];

    }

}