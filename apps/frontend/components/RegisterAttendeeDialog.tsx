'use client';

import { useState } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import * as z from 'zod';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { eventApi, Event, RegisterAttendeeData } from '@/lib/api';
import { UserPlus, Mail, User, Calendar, MapPin, Users } from 'lucide-react';
import { format } from 'date-fns';

const registerAttendeeSchema = z.object({
  name: z.string().min(1, 'Name is required').max(255, 'Name is too long'),
  email: z.string().email('Please enter a valid email address').max(255, 'Email is too long'),
});

type RegisterAttendeeFormData = z.infer<typeof registerAttendeeSchema>;

interface RegisterAttendeeDialogProps {
  open: boolean;
  onOpenChange: (open: boolean) => void;
  event: Event;
  onAttendeeRegistered: () => void;
}

export default function RegisterAttendeeDialog({ 
  open, 
  onOpenChange, 
  event, 
  onAttendeeRegistered 
}: RegisterAttendeeDialogProps) {
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [success, setSuccess] = useState(false);

  const {
    register,
    handleSubmit,
    formState: { errors },
    reset,
  } = useForm<RegisterAttendeeFormData>({
    resolver: zodResolver(registerAttendeeSchema),
  });

  const onSubmit = async (data: RegisterAttendeeFormData) => {
    try {
      setIsSubmitting(true);
      setError(null);
      setSuccess(false);

      await eventApi.registerAttendee(event.id, data);
      setSuccess(true);
      reset();
      
      // Close dialog after a short delay to show success message
      setTimeout(() => {
        onAttendeeRegistered();
      }, 1500);
    } catch (err: any) {
      setError(err.response?.data?.message || 'Failed to register for event');
    } finally {
      setIsSubmitting(false);
    }
  };

  const handleClose = () => {
    reset();
    setError(null);
    setSuccess(false);
    onOpenChange(false);
  };

  const isEventFull = (event.attendees_count || 0) >= event.max_capacity;

  return (
    <Dialog open={open} onOpenChange={handleClose}>
      <DialogContent className="sm:max-w-[500px]">
        <DialogHeader>
          <DialogTitle className="flex items-center gap-2">
            <UserPlus className="h-5 w-5" />
            Register for Event
          </DialogTitle>
          <DialogDescription>
            Register to attend this event.
          </DialogDescription>
        </DialogHeader>

        {/* Event Info */}
        <div className="bg-gray-50 p-4 rounded-lg mb-4">
          <h3 className="font-semibold text-lg mb-2">{event.name}</h3>
          <div className="space-y-2 text-sm text-gray-600">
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
                {event.max_capacity - (event.attendees_count || 0)} spots available
              </span>
            </div>
          </div>
        </div>

        {isEventFull ? (
          <div className="text-center py-8">
            <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
              <p className="font-semibold">Event is Full</p>
              <p className="text-sm">This event has reached its maximum capacity.</p>
            </div>
            <Button variant="outline" onClick={handleClose} className="mt-4">
              Close
            </Button>
          </div>
        ) : success ? (
          <div className="text-center py-8">
            <div className="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
              <p className="font-semibold">Registration Successful!</p>
              <p className="text-sm">You have been registered for this event.</p>
            </div>
          </div>
        ) : (
          <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
            {error && (
              <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                {error}
              </div>
            )}

            <div className="space-y-2">
              <Label htmlFor="name" className="flex items-center gap-2">
                <User className="h-4 w-4" />
                Full Name
              </Label>
              <Input
                id="name"
                {...register('name')}
                placeholder="Enter your full name"
                className={errors.name ? 'border-red-500' : ''}
              />
              {errors.name && (
                <p className="text-sm text-red-600">{errors.name.message}</p>
              )}
            </div>

            <div className="space-y-2">
              <Label htmlFor="email" className="flex items-center gap-2">
                <Mail className="h-4 w-4" />
                Email Address
              </Label>
              <Input
                id="email"
                type="email"
                {...register('email')}
                placeholder="Enter your email address"
                className={errors.email ? 'border-red-500' : ''}
              />
              {errors.email && (
                <p className="text-sm text-red-600">{errors.email.message}</p>
              )}
            </div>

            <div className="flex justify-end gap-2 pt-4">
              <Button type="button" variant="outline" onClick={handleClose}>
                Cancel
              </Button>
              <Button type="submit" disabled={isSubmitting}>
                {isSubmitting ? 'Registering...' : 'Register for Event'}
              </Button>
            </div>
          </form>
        )}
      </DialogContent>
    </Dialog>
  );
}
