<?php

namespace App\Http\Controllers;

use App\Http\Requests\InterviewRequest;
use App\Http\Resources\InterviewResource;
use App\Models\Application;
use App\Models\Interview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;

class InterviewController extends Controller
{
    public function index(Application $application): AnonymousResourceCollection
    {
        return InterviewResource::collection($application->interviews()->orderBy('scheduled_at')->get());
    }

    public function store(InterviewRequest $request, Application $application): JsonResponse
    {
        $interview = $application->interviews()->create($request->validated());

        Log::info('Interview scheduled', [
            'user_id' => $request->user()->id,
            'action' => 'interview.create',
            'application_id' => $application->id,
            'interview_id' => $interview->id,
        ]);

        return (new InterviewResource($interview))
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(Request $request, Interview $interview): JsonResponse
    {
        $interview->delete();

        Log::info('Interview deleted', [
            'user_id' => $request->user()->id,
            'action' => 'interview.delete',
            'application_id' => $interview->application_id,
            'interview_id' => $interview->id,
        ]);

        return response()->json(['message' => 'Jadwal dihapus.']);
    }
}