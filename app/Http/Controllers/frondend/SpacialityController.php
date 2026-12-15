<?php

namespace App\Http\Controllers\frondend;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Facility;
use App\Models\SpacialityBanner;
use App\Models\SpacialityBlogSection;
use App\Models\SpacialityContent;
use App\Models\SpacialityFeature;
use App\Models\SpacialityProductSection;
use App\Models\SpacialityTeamSection;
use Illuminate\Http\Request;

class SpacialityController extends Controller
{
    public function index(Request $request)
    {
        $departments = Department::query()
            ->orderBy('name')
            ->get();
        $departmentId = $request->integer('department_id');

        if (!$departmentId) {
            $firstDepartment = $departments->first();

            if ($firstDepartment) {
                return redirect()->route('Specialities.index', ['department_id' => $firstDepartment->id]);
            }
        }

        $data['selectedDepartment'] = $departmentId
            ? $departments->firstWhere('id', $departmentId)
            : null;

        abort_if($departmentId && !$data['selectedDepartment'], 404);

        $doctorQuery = Doctor::with('doctorDepartments.department')
            ->where('status', 'active');

        if (!empty($data['selectedDepartment'])) {
            $doctorQuery->whereHas('doctorDepartments', function ($query) use ($departmentId) {
                $query->where('department_id', $departmentId);
            });
        }

        $data['banner'] = !empty($data['selectedDepartment'])
            ? SpacialityBanner::query()->where('department_id', $departmentId)->first()
            : null;
        $data['feature'] = !empty($data['selectedDepartment'])
            ? SpacialityFeature::query()->with('featureContents')->where('department_id', $departmentId)->first()
            : null;
        $data['doctors'] = $doctorQuery->get();
        $data['contents'] = !empty($data['selectedDepartment'])
            ? SpacialityContent::query()->with('subContents')->where('department_id', $departmentId)->first()
            : null;
        $data['productSection'] = !empty($data['selectedDepartment'])
            ? SpacialityProductSection::query()->with('items')->where('department_id', $departmentId)->first()
            : null;
        $data['teamSection'] = !empty($data['selectedDepartment'])
            ? SpacialityTeamSection::query()->where('department_id', $departmentId)->first()
            : null;
        $data['blogSection'] = !empty($data['selectedDepartment'])
            ? SpacialityBlogSection::query()->with('blogs.category')->where('department_id', $departmentId)->first()
            : null;
        $data['blog'] = $data['blogSection']?->blogs ?? collect();
        $data['facility'] = Facility::with('content')->first();
        $data['noSpecialityMessage'] = $this->buildMissingContentMessage(
            $data['selectedDepartment'],
            $data['banner'],
            $data['contents'],
            $data['feature'],
            $data['productSection'],
            $data['teamSection'],
            $data['blog']
        );
        $data['banner'] = $data['banner'] ?? $this->makeFallbackBanner($data['selectedDepartment']);

        return view('frondend.spaciality.index', $data);
    }

    private function buildMissingContentMessage(
        ?Department $department,
        ?SpacialityBanner $banner,
        ?SpacialityContent $content,
        ?SpacialityFeature $feature,
        ?SpacialityProductSection $productSection,
        ?SpacialityTeamSection $teamSection,
        $blog
    ): ?string {
        $hasContent = $banner
            || $content
            || $feature
            || $productSection
            || $teamSection
            || ($blog && $blog->isNotEmpty());

        if ($hasContent || !$department) {
            return null;
        }

        return 'Speciality content is not added yet for ' . $department->name . '.';
    }

    private function makeFallbackBanner(?Department $department): SpacialityBanner
    {
        $departmentName = $department?->name ?? 'Speciality';
        $banner = new SpacialityBanner();
        $banner->title = 'Our ' . $departmentName;
        $banner->description = 'We stay ahead of the leveraging cutting-edge technologies and strategies to keep. We stay ahead of the leveraging cutting-edge technologies and strategies to keep.';
        $banner->contact_button_text = 'Call us +91 234524678';
        $banner->contact_button_url = 'tel:+91234524678';
        $banner->primary_button_text = 'Call us';
        $banner->primary_button_url = 'tel:+91234524678';

        return $banner;
    }
}
