<?php

namespace App\Support;

use App\Models\CvAsset;
use App\Models\EducationEntry;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SkillCategory;

/**
 * Shapes the data sent to the Inertia frontend.
 *
 * Keeping the shape in one place makes the TypeScript type definition in
 * resources/js/types/profile.ts a faithful mirror of what the controller emits.
 */
class ProfilePayload
{
    public static function build(): array
    {
        $profile = Profile::current();

        $experiences = Experience::query()
            ->orderBy('display_order')
            ->get()
            ->map(fn (Experience $exp) => [
                'id' => $exp->id,
                'role' => $exp->role,
                'company' => $exp->company,
                'location' => $exp->location,
                'period' => $exp->period,
                'start_label' => $exp->start_label,
                'end_label' => $exp->is_current ? null : $exp->end_label,
                'is_current' => $exp->is_current,
                'bullets' => $exp->bullets ?? [],
            ])
            ->values()
            ->all();

        $skills = SkillCategory::query()
            ->with(['skills' => fn ($q) => $q->orderBy('display_order')])
            ->orderBy('display_order')
            ->get()
            ->map(fn (SkillCategory $cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'skills' => $cat->skills->map(fn ($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                ])->values()->all(),
            ])
            ->values()
            ->all();

        $education = EducationEntry::query()
            ->orderBy('display_order')
            ->get()
            ->map(fn (EducationEntry $ed) => [
                'id' => $ed->id,
                'title' => $ed->title,
                'institution' => $ed->institution,
                'year' => $ed->year,
                'description' => $ed->description,
            ])
            ->values()
            ->all();

        $projects = Project::query()
            ->published()
            ->orderBy('display_order')
            ->get()
            ->map(fn (Project $project) => [
                'id' => $project->id,
                'slug' => $project->slug,
                'name' => $project->name,
                'summary' => $project->summary,
                'tags' => $project->tags ?? [],
                'is_featured' => $project->is_featured,
                'external_url' => $project->external_url,
            ])
            ->values()
            ->all();

        $cv = CvAsset::query()->current()->first();

        return [
            'profile' => [
                'name' => $profile->name,
                'title' => $profile->title,
                'tagline' => $profile->tagline,
                'summary' => $profile->summary,
                'email' => $profile->email,
                'phone' => $profile->phone,
                'location' => $profile->location,
                'socials' => $profile->socials ?? [],
                'avatar_path' => $profile->avatar_path,
                'og_image_path' => $profile->og_image_path,
            ],
            'experiences' => $experiences,
            'skill_groups' => $skills,
            'education' => $education,
            'projects' => $projects,
            'cv' => $cv ? [
                'version_label' => $cv->version_label,
                'download_url' => route('cv.download'),
                'file_size' => $cv->file_size,
            ] : null,
        ];
    }
}
