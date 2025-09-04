'use client';

import { useState, useEffect } from 'react';
import { Event, eventApi } from '@/lib/api';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Calendar, MapPin, Users, Plus, Clock } from 'lucide-react';
import { format } from 'date-fns';
import CreateEventDialog from '@/components/CreateEventDialog';
import EventAttendeesDialog from '@/components/EventAttendeesDialog';
import RegisterAttendeeDialog from '@/components/RegisterAttendeeDialog';

export default function Home() {
  const [events, setEvents] = useState<Event[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [createEventOpen, setCreateEventOpen] = useState(false);
  const [attendeesOpen, setAttendeesOpen] = useState(false);
  const [registerOpen, setRegisterOpen] = useState(false);
  const [selectedEvent, setSelectedEvent] = useState<Event | null>(null);

  const fetchEvents = async () => {
    try {
      setLoading(true);
      const eventsData = await eventApi.getEvents();
      setEvents(eventsData);
      setError(null);
    } catch (err) {
      setError('Failed to fetch events');
      console.error('Error fetching events:', err);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchEvents();
  }, []);

  const handleCreateEvent = async () => {
    await fetchEvents();
    setCreateEventOpen(false);
  };

  const handleRegisterAttendee = async () => {
    await fetchEvents();
    setRegisterOpen(false);
  };

  const handleViewAttendees = (event: Event) => {
    setSelectedEvent(event);
    setAttendeesOpen(true);
  };

  const handleRegisterForEvent = (event: Event) => {
    setSelectedEvent(event);
    setRegisterOpen(true);
  };

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-center">
          <div className="animate-spin rounded-full h-32 w-32 border-b-2 border-gray-900 mx-auto"></div>
          <p className="mt-4 text-lg">Loading events...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50">
      <div className="container mx-auto px-4 py-8">
        <div className="flex justify-between items-center mb-8">
          <div>
            <h1 className="text-3xl font-bold text-gray-900">Event Management System</h1>
            <p className="text-gray-600 mt-2">Manage and register for events</p>
          </div>
          <Button onClick={() => setCreateEventOpen(true)} className="flex items-center gap-2">
            <Plus className="h-4 w-4" />
            Create Event
          </Button>
        </div>

        {error && (
          <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
            {error}
          </div>
        )}

        {events.length === 0 ? (
          <Card>
            <CardContent className="text-center py-12">
              <Calendar className="h-12 w-12 text-gray-400 mx-auto mb-4" />
              <h3 className="text-lg font-semibold text-gray-900 mb-2">No events found</h3>
              <p className="text-gray-600 mb-4">Get started by creating your first event.</p>
              <Button onClick={() => setCreateEventOpen(true)}>
                Create Event
              </Button>
            </CardContent>
          </Card>
        ) : (
          <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            {events.map((event) => (
              <Card key={event.id} className="hover:shadow-lg transition-shadow">
                <CardHeader>
                  <div className="flex justify-between items-start">
                    <CardTitle className="text-xl">{event.name}</CardTitle>
                    <Badge variant="secondary">
                      {event.attendees_count || 0}/{event.max_capacity}
                    </Badge>
                  </div>
                  <CardDescription className="flex items-center gap-2">
                    <MapPin className="h-4 w-4" />
                    {event.location}
                  </CardDescription>
                </CardHeader>
                <CardContent>
                  <div className="space-y-3">
                    <div className="flex items-center gap-2 text-sm text-gray-600">
                      <Clock className="h-4 w-4" />
                      <span>
                        {format(new Date(event.start_time), 'MMM dd, yyyy HH:mm')} - {' '}
                        {format(new Date(event.end_time), 'HH:mm')}
                      </span>
                    </div>
                    
                    <div className="flex items-center gap-2 text-sm text-gray-600">
                      <Users className="h-4 w-4" />
                      <span>
                        {event.max_capacity - (event.attendees_count || 0)} spots available
                      </span>
                    </div>

                    <div className="flex gap-2 pt-2">
                      <Button
                        variant="outline"
                        size="sm"
                        onClick={() => handleViewAttendees(event)}
                        className="flex-1"
                      >
                        View Attendees
                      </Button>
                      <Button
                        size="sm"
                        onClick={() => handleRegisterForEvent(event)}
                        disabled={(event.attendees_count || 0) >= event.max_capacity}
                        className="flex-1"
                      >
                        Register
                      </Button>
                    </div>
                  </div>
                </CardContent>
              </Card>
            ))}
          </div>
        )}

        <CreateEventDialog
          open={createEventOpen}
          onOpenChange={setCreateEventOpen}
          onEventCreated={handleCreateEvent}
        />

        {selectedEvent && (
          <>
            <EventAttendeesDialog
              open={attendeesOpen}
              onOpenChange={setAttendeesOpen}
              event={selectedEvent}
            />
            <RegisterAttendeeDialog
              open={registerOpen}
              onOpenChange={setRegisterOpen}
              event={selectedEvent}
              onAttendeeRegistered={handleRegisterAttendee}
            />
          </>
        )}
      </div>
    </div>
  );
}
