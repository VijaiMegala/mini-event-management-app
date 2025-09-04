<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="Event Management API",
 *     version="1.0.0",
 *     description="A comprehensive API for managing events and attendees",
 *     @OA\Contact(
 *         email="admin@eventmanagement.com"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Development Server"
 * )
 * 
 * @OA\Tag(
 *     name="Events",
 *     description="Event management endpoints"
 * )
 */
class EventController extends Controller
{
    /**
     * @OA\Get(
     *     path="/events",
     *     summary="Get all upcoming events",
     *     description="Retrieve a list of all upcoming events with attendee counts",
     *     tags={"Events"},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Tech Conference 2024"),
     *                     @OA\Property(property="location", type="string", example="Convention Center"),
     *                     @OA\Property(property="start_time", type="string", format="datetime", example="2024-12-15 09:00:00"),
     *                     @OA\Property(property="end_time", type="string", format="datetime", example="2024-12-15 17:00:00"),
     *                     @OA\Property(property="max_capacity", type="integer", example=100),
     *                     @OA\Property(property="attendees_count", type="integer", example=25),
     *                     @OA\Property(property="created_at", type="string", format="datetime"),
     *                     @OA\Property(property="updated_at", type="string", format="datetime")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        $events = Event::upcoming()
            ->withCount('attendees')
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * @OA\Post(
     *     path="/events",
     *     summary="Create a new event",
     *     description="Create a new event with the provided details",
     *     tags={"Events"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "location", "start_time", "end_time", "max_capacity"},
     *             @OA\Property(property="name", type="string", example="Tech Conference 2024", description="Event name"),
     *             @OA\Property(property="location", type="string", example="Convention Center", description="Event location"),
     *             @OA\Property(property="start_time", type="string", format="datetime", example="2024-12-15 09:00:00", description="Event start time"),
     *             @OA\Property(property="end_time", type="string", format="datetime", example="2024-12-15 17:00:00", description="Event end time"),
     *             @OA\Property(property="max_capacity", type="integer", example=100, description="Maximum number of attendees")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Event created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Event created successfully"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Tech Conference 2024"),
     *                 @OA\Property(property="location", type="string", example="Convention Center"),
     *                 @OA\Property(property="start_time", type="string", format="datetime", example="2024-12-15 09:00:00"),
     *                 @OA\Property(property="end_time", type="string", format="datetime", example="2024-12-15 17:00:00"),
     *                 @OA\Property(property="max_capacity", type="integer", example=100),
     *                 @OA\Property(property="created_at", type="string", format="datetime"),
     *                 @OA\Property(property="updated_at", type="string", format="datetime")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation failed"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(property="name", type="array", @OA\Items(type="string")),
     *                 @OA\Property(property="location", type="array", @OA\Items(type="string")),
     *                 @OA\Property(property="start_time", type="array", @OA\Items(type="string")),
     *                 @OA\Property(property="end_time", type="array", @OA\Items(type="string")),
     *                 @OA\Property(property="max_capacity", type="array", @OA\Items(type="string"))
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Failed to create event"),
     *             @OA\Property(property="error", type="string", example="Database connection failed")
     *         )
     *     )
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'max_capacity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $event = Event::create($request->all());
            
            return response()->json([
                'success' => true,
                'message' => 'Event created successfully',
                'data' => $event
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/events/{id}",
     *     summary="Get event details",
     *     description="Retrieve details of a specific event by ID",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Event ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Tech Conference 2024"),
     *                 @OA\Property(property="location", type="string", example="Convention Center"),
     *                 @OA\Property(property="start_time", type="string", format="datetime", example="2024-12-15 09:00:00"),
     *                 @OA\Property(property="end_time", type="string", format="datetime", example="2024-12-15 17:00:00"),
     *                 @OA\Property(property="max_capacity", type="integer", example=100),
     *                 @OA\Property(property="attendees_count", type="integer", example=25),
     *                 @OA\Property(property="created_at", type="string", format="datetime"),
     *                 @OA\Property(property="updated_at", type="string", format="datetime")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Event not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Event not found")
     *         )
     *     )
     * )
     */
    public function show(string $id): JsonResponse
    {
        try {
            $event = Event::withCount('attendees')->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $event
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        }
    }

    /**
     * @OA\Post(
     *     path="/events/{id}/register",
     *     summary="Register attendee for event",
     *     description="Register a new attendee for a specific event",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Event ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "email"},
     *             @OA\Property(property="name", type="string", example="John Doe", description="Attendee name"),
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com", description="Attendee email")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Attendee registered successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Successfully registered for the event"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="email", type="string", example="john@example.com"),
     *                 @OA\Property(property="event_id", type="integer", example=1),
     *                 @OA\Property(property="created_at", type="string", format="datetime"),
     *                 @OA\Property(property="updated_at", type="string", format="datetime")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Cannot register for past events")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation failed"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(property="name", type="array", @OA\Items(type="string")),
     *                 @OA\Property(property="email", type="array", @OA\Items(type="string"))
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Failed to register attendee"),
     *             @OA\Property(property="error", type="string", example="Database connection failed")
     *         )
     *     )
     * )
     */
    public function register(Request $request, string $eventId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $event = Event::findOrFail($eventId);

            // Check if event is still upcoming
            if (!$event->isUpcoming()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot register for past events'
                ], 400);
            }

            // Check capacity
            if (!$event->hasAvailableCapacity()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event is at full capacity'
                ], 400);
            }

            // Check for duplicate registration
            $existingAttendee = $event->attendees()
                ->where('email', $request->email)
                ->first();

            if ($existingAttendee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email already registered for this event'
                ], 400);
            }

            $attendee = $event->attendees()->create([
                'name' => $request->name,
                'email' => $request->email
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Successfully registered for the event',
                'data' => $attendee
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to register attendee',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/events/{id}/attendees",
     *     summary="Get event attendees",
     *     description="Retrieve all attendees for a specific event",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Event ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="event",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Tech Conference 2024"),
     *                     @OA\Property(property="location", type="string", example="Convention Center"),
     *                     @OA\Property(property="start_time", type="string", format="datetime", example="2024-12-15 09:00:00"),
     *                     @OA\Property(property="end_time", type="string", format="datetime", example="2024-12-15 17:00:00"),
     *                     @OA\Property(property="max_capacity", type="integer", example=100)
     *                 ),
     *                 @OA\Property(
     *                     property="attendees",
     *                     type="array",
     *                     @OA\Items(
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="name", type="string", example="John Doe"),
     *                         @OA\Property(property="email", type="string", example="john@example.com"),
     *                         @OA\Property(property="event_id", type="integer", example=1),
     *                         @OA\Property(property="created_at", type="string", format="datetime"),
     *                         @OA\Property(property="updated_at", type="string", format="datetime")
     *                     )
     *                 ),
     *                 @OA\Property(property="total_attendees", type="integer", example=25),
     *                 @OA\Property(property="available_capacity", type="integer", example=75)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Event not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Event not found")
     *         )
     *     )
     * )
     */
    public function attendees(string $eventId): JsonResponse
    {
        try {
            $event = Event::findOrFail($eventId);
            $attendees = $event->attendees()->orderBy('created_at')->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'event' => $event,
                    'attendees' => $attendees,
                    'total_attendees' => $attendees->count(),
                    'available_capacity' => $event->max_capacity - $attendees->count()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        }
    }
}
