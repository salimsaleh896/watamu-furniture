namespace App\Http\Controllers;

use Iankumu\Mpesa\Facades\Mpesa;
use Illuminate\Http\Request;

class MpesaController extends Controller
{
public function stkPush(Request $request)
{
$amount = $request->amount; // Total cost of furniture
$phone = "2547xxxxxxxx"; // Customer's phone number

$response = Mpesa::stkpush($phone, $amount, "Watamu Rattan Payment");

return $response;
}
}