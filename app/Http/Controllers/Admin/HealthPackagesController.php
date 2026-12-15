<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HealthPakageBanner;
use App\Models\HealthPackagecontent;
use Illuminate\Support\Facades\DB;
use App\Models\HealthPackageBlog;
use App\Models\pages;

class HealthPackagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $page = pages::with('seo')->findOrFail($id);
        $data['id'] = $id;
        $data["banner"]  = HealthPakageBanner::where('pages_id', $id)->first();
        $data["content"] = HealthPackagecontent::where('pages_id', $id)->first();
        $data['blog']    = HealthPackageBlog::where('pages_id', $id)->get();
        $data["category"] = DB::table('category')->select('id', 'name')->get();
        $data['seo'] = $page->seo;
        return view('admin.health_package.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
            'description' => 'required',
            'image'              => $request->banner_id
                ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                : 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->banner_id) {
            $banner = HealthPakageBanner::findOrFail($request->banner_id);
            $banner->image = $banner->image;
        } else {
            $banner = new HealthPakageBanner();
        }

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $destinationPath = public_path('images/health_package/banner');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);

            $banner->image = 'images/health_package/banner/' . $imageName;
        }

        $banner->pages_id    = $request->pages_id;
        $banner->title       = $request->title;
        $banner->description      = $request->description;
        $banner->button_text = $request->button_text;
        $banner->save();

        return $this->redirectToBuilder($request->pages_id, 'Package banner created successfully.', 'bannerSection');
    }

    public function ContentStore(Request $request)
    {
        $request->validate([
            'content_title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
        ]);

        if ($request->content_id) {
            $content = HealthPackagecontent::find($request->content_id);

            $content->update([
                'title'      => $request->content_title,
                'sub_title' => $request->sub_title,
            ]);
        } else {

            HealthPackagecontent::create([
                'pages_id'   => $request->pages_id,
                'title'      => $request->content_title,
                'sub_title' => $request->sub_title,
            ]);
        }

        return $this->redirectToBuilder($request->pages_id, 'Package content created successfully.', 'contentSection');
    }

    public function blogStore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'category_id.*'        => 'required',
            'blog_title.*'         => 'required|string|max:255',
            'sub_titles.*'     => 'required|string|max:255',
            'name.*'          => 'required|string|max:255',
            'designation.*'   => 'required|string|max:255',
            'amount.*'        => 'nullable|string|max:255',
            'button_text.*'   => 'nullable|string|max:255',
            'button_url.*'    => 'nullable|string|max:2048',
            'image.*'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        foreach ($request->input('blog_title', []) as $key => $title) {
            $blogId = $request->input('blog_id.' . $key);

            if (! $blogId && ! $request->hasFile('image.' . $key)) {
                return back()
                    ->withErrors(['image.' . $key => 'An image is required for a new package card.'])
                    ->withInput();
            }
        }

        $savedIds = [];

        foreach ($request->blog_title as $key => $value) {

            $blogId = $request->blog_id[$key] ?? null;

            if ($blogId) {
                $blog = HealthPackageBlog::find($blogId);
            } else {
                $blog = new HealthPackageBlog();
                $blog->pages_id = $request->pages_id;
            }

            $imagePath = $blog->image ?? null;

            // IMAGE UPLOAD
            if ($request->hasFile('image') && isset($request->file('image')[$key])) {

                // delete old image
                if ($blog->image && file_exists(public_path($blog->image))) {
                    unlink(public_path($blog->image));
                }

                $image = $request->file('image')[$key];
                $imageName = time() . '_' . $key . '.' . $image->getClientOriginalExtension();

                $destinationPath = public_path('images/health_package/blog');

                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                $image->move($destinationPath, $imageName);
                $imagePath = 'images/health_package/blog/' . $imageName;
            }

            $blog->category_id = $request->category_id[$key];
            $blog->title       = $request->blog_title[$key];
            $blog->sub_title   = $request->sub_titles[$key];
            $blog->name        = $request->name[$key];
            $blog->designation = $request->designation[$key];
            $blog->amount      = $request->amount[$key] ?? null;
            $blog->button_text = $request->button_text[$key] ?? null;
            $blog->button_url  = $request->button_url[$key] ?? null;
            $blog->image       = $imagePath;
            $blog->save();

            $savedIds[] = $blog->id;
        }

        // DELETE REMOVED ROWS
        // HealthPackageBlog::where('pages_id', $request->pages_id)
        //     ->whereNotIn('id', $savedIds)
        //     ->delete();


        return $this->redirectToBuilder($request->pages_id, 'Package blog created successfully.', 'mid_content_Section');
    }

    private function redirectToBuilder(int $pageId, string $message, string $activeTab)
    {
        return redirect()->route('admin.health-packages.create', $pageId)
            ->with('success', $message)
            ->with('active_tab', $activeTab);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
