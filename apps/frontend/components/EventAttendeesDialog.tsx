'use client';

import { useState, useEffect } from 'react';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { eventApi, Event, Attendee } from '@/lib/api';
import { Users, Mail, Calendar, MapPin } from 'lucide-react';
import { format } from 'date-fns';

interface EventAttendeesDialogProps {
  open: boolean;
  onOpenChange: (open: boolean) => void;
  event: Event;
}

export default function EventAttendeesDialog({ open, onOpenChange, event }: EventAttendeesDialogProps) {
  const [attendees, setAttendees] = useState<Attendee[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [totalAttendees, setTotalAttendees] = useState(0);
  const [availableCapacity, setAvailableCapacity] = useState(0);

  const fetchAttendees = async () => {
    try {
      setLoading(true);
      setError(null);
      const data = await eventApi.getEventAttendees(event.id);
      setAttendees(data.attendees);
      setTotalAttendees(data.total_attendees);
      setAvailableCapacity(data.available_capacity);
    } catch (err: any) {
      setError(err.response?.data?.message || 'Failed to fetch attendees');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    if (open) {
      fetchAttendees();
    }
  }, [open, event.id]);

  return (
    <Dialog open={open} onOpenChange={onOpenChange}>
      <DialogContent className="sm:max-w-[700px] max-h-[80vh] overflow-hidden flex flex-col">
        <DialogHeader>
          <DialogTitle className="flex items-center gap-2">
            <Users className="h-5 w-5" />
            Event Attendees
          </DialogTitle>
          <DialogDescription>
            View all registered attendees for this event.
          </DialogDescription>
        </DialogHeader>

        <div className="space-y-4 flex-1 overflow-hidden">
          {/* Event Info */}
          <div className="bg-gray-50 p-4 rounded-lg">
            <h3 className="font-semibold text-lg mb-2">{event.name}</h3>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
              <div className="flex items-center gap-2">
                <MapPin className="h-4 w-4" />
                <span>{event.location}</span>
              </div>
              <div className="flex items-center gap-2">
                <Calendar className="h-4 w-4" />
                <span>
                  {format(new Date(event.start_time), 'MMM dd, yyyy HH:mm')} - {' '}
                  {format(new Date(event.end_time), 'HH:mm')}
                </span>
              </div>
              <div className="flex items-center gap-2">
                <Users className="h-4 w-4" />
                <span>
                  <Badge variant="secondary">
                    {totalAttendees}/{event.max_capacity}
                  </Badge>
                  {' '}attendees
                </span>
              </div>
            </div>
          </div>

          {/* Capacity Info */}
          <div className="flex items-center justify-between">
            <div className="text-sm text-gray-600">
              {availableCapacity > 0 ? (
                <span className="text-green-600">
                  {availableCapacity} spots available
                </span>
              ) : (
                <span className="text-red-600">Event is full</span>
              )}
            </div>
            <Button variant="outline" size="sm" onClick={fetchAttendees} disabled={loading}>
              {loading ? 'Refreshing...' : 'Refresh'}
            </Button>
          </div>

          {/* Error Message */}
          {error && (
            <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
              {error}
            </div>
          )}

          {/* Attendees Table */}
          <div className="border rounded-lg overflow-hidden flex-1 overflow-y-auto">
            {loading ? (
              <div className="flex items-center justify-center py-8">
                <div className="text-center">
                  <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900 mx-auto"></div>
                  <p className="mt-2 text-sm text-gray-600">Loading attendees...</p>
                </div>
              </div>
            ) : attendees.length === 0 ? (
              <div className="text-center py-8">
                <Users className="h-12 w-12 text-gray-400 mx-auto mb-4" />
                <p className="text-gray-600">No attendees registered yet.</p>
              </div>
            ) : (
              <Table>
                <TableHeader>
                  <TableRow>
                    <TableHead>Name</TableHead>
                    <TableHead>Email</TableHead>
                    <TableHead>Registered</TableHead>
                  </TableRow>
                </TableHeader>
                <TableBody>
                  {attendees.map((attendee) => (
                    <TableRow key={attendee.id}>
                      <TableCell className="font-medium">{attendee.name}</TableCell>
                      <TableCell className="flex items-center gap-2">
                        <Mail className="h-4 w-4 text-gray-400" />
                        {attendee.email}
                      </TableCell>
                      <TableCell className="text-sm text-gray-600">
                        {format(new Date(attendee.created_at), 'MMM dd, yyyy HH:mm')}
                      </TableCell>
                    </TableRow>
                  ))}
                </TableBody>
              </Table>
            )}
          </div>
        </div>

        <div className="flex justify-end pt-4">
          <Button variant="outline" onClick={() => onOpenChange(false)}>
            Close
          </Button>
        </div>
      </DialogContent>
    </Dialog>
  );
}
