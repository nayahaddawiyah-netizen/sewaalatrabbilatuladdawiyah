<?
namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Penyewa;
use Illuminate\Http\Request;

class PenyewaController extends Controller
{
    public function index()
    {
        $data = Penyewa::latest()->get();
        return view('user.penyewa.index', compact('data'));
    }

    public function create()
    {
        return view('user.penyewa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:penyewas',
            'no_hp' => 'required',
            'password' => 'required|min:6',
        ]);

        Penyewa::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'no_hp' => $request->no_hp,
            'password' => bcrypt($request->password),
        ]);

        return redirect('/penyewa')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Penyewa::findOrFail($id);
        return view('user.penyewa.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Penyewa::findOrFail($id);

        $data->update([
            'nama' => $request->nama,
            'username' => $request->username,
            'no_hp' => $request->no_hp,
        ]);

        return redirect('/penyewa')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Penyewa::destroy($id);
        return redirect('/penyewa')->with('success', 'Data berhasil dihapus');
    }

    public function show($id)
    {
        $data = Penyewa::findOrFail($id);
        return view('user.penyewa.show', compact('data'));
    }
}