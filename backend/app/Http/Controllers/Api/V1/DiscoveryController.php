<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DiscoveryController extends Controller
{
    private function response(string $message,mixed $data=[],mixed $meta=[]):JsonResponse{return response()->json(['success'=>true,'message'=>$message,'data'=>$data,'meta'=>$meta]);}
    public function home(Request $request):JsonResponse { $locale=$request->string('locale')->lower()->value()?:'en'; if(!in_array($locale,['en','my'],true))$locale='en'; $key='luxora:public:home:v1:'.$locale; $data=Cache::remember($key,now()->addMinutes((int)config('cache.luxora_home_ttl',5)),function()use($locale){$version=DB::table('home_page_versions')->where('status','published')->latest('published_at')->first();if(!$version)return ['version'=>null,'locale'=>$locale,'sections'=>[]];$sections=DB::table('home_sections')->where('home_page_version_id',$version->id)->where('is_enabled',true)->orderBy('sort_order')->limit(20)->get()->map(fn($s)=>['id'=>$s->id,'type'=>$s->section_type,'title'=>$s->title,'subtitle'=>$s->subtitle,'layout'=>$s->layout,'items'=>[]])->values();return ['version'=>$version->version_number,'locale'=>$locale,'sections'=>$sections];}); return $this->response('Home content loaded',$data,['content_version'=>$data['version']??null]); }
    public function hotels(Request $request):JsonResponse { $allowed=['name','created_at','star_classification'];$sort=in_array($request->input('sort'),$allowed,true)?$request->input('sort'):'name';$query=DB::table('hotels')->select(['id','slug','name','short_description','city','country_code','star_classification','cover_image_id'])->where('publication_status','published')->whereNull('deleted_at');if($request->filled('keyword'))$query->where('name','ilike','%'.addcslashes($request->input('keyword'),'%_').'%');if($request->filled('destination'))$query->where('city',$request->input('destination'));$items=$query->orderBy($sort)->paginate(min(max((int)$request->input('per_page',12),1),50));return $this->response('Hotels loaded',$items->items(),['current_page'=>$items->currentPage(),'last_page'=>$items->lastPage(),'total'=>$items->total()]); }
    public function hotel(string $slug):JsonResponse{$hotel=DB::table('hotels')->select(['id','slug','name','short_description','description','address','city','country_code','star_classification','cover_image_id','timezone','currency'])->where('slug',$slug)->where('publication_status','published')->whereNull('deleted_at')->first();abort_if(!$hotel,404,'Hotel not found.');return $this->response('Hotel loaded',['hotel'=>$hotel]);}
    public function categories():JsonResponse{return $this->response('Categories loaded',DB::table('hotel_categories')->where('is_active',true)->orderBy('sort_order')->get());}
    public function destinations():JsonResponse{return $this->response('Destinations loaded',DB::table('destinations')->where('is_active',true)->orderBy('sort_order')->get());}
    public function amenities():JsonResponse{return $this->response('Amenities loaded',DB::table('amenities')->where('is_active',true)->orderBy('sort_order')->get());}
    public function offers():JsonResponse{return $this->response('Offers loaded',DB::table('offers')->where('publication_status','published')->where(function($q){$q->whereNull('starts_at')->orWhere('starts_at','<=',now());})->where(function($q){$q->whereNull('ends_at')->orWhere('ends_at','>=',now());})->orderBy('sort_order')->paginate(12));}
}
