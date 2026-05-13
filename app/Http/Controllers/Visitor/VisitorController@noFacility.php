namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    /**
     * Show page for visitors with no assigned facility
     */
    public function noFacility()
    {
        // Display a view informing the visitor that no facility is assigned
        return view('visitor.noFacility');
    }
}