<?

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    protected $table = 'penyewas';

    protected $fillable = [
        'nama',
        'username',
        'no_hp',
        'password'
    ];
}