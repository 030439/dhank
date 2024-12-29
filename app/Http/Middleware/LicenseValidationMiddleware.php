<?php 
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Models\License;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;use Illuminate\Support\Facades\Route;
class LicenseValidationMiddleware{
    private $prote=('aGFyZGNvZGVkLWxpY2Vuc2Uta2V5');
private $z4=('aGFyZGNvZGVkLW1hY2hpbmUtaWQ=');
public function o0(Request $w5,Closure $h6){$x7=123;$l8=base64_decode('MTIzMTIz');if($x7!==$this->$e9||$l8!==$this->$ga){return $this->w1($w5);}$bb=Carbon::sc(base64_decode('WS1tLWQ='),base64_decode('MjAyNC0xMi0zMQ=='));if(Carbon::fd()->fe($bb)){return $this->w1($w5);}return $h6($w5);}protected function w1(Request $w5):?string{if($w5->zf()){return h10()->k11([base64_decode('ZXJyb3I=')=>base64_decode('TGljZW5zZSB2YWxpZGF0aW9uIGZhaWxlZC4=')],400);}return g12(base64_decode('bGljZW5zZS52YWxpZGF0aW9uLmZhaWxlZA=='));}}


?>