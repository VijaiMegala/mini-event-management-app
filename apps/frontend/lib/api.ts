import axios from 'axios';

const API_BASE_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
    'X-Timezone': Intl.DateTimeFormat().resolvedOptions().timeZone,
  },
});

// Event types
export interface Event {
  id: number;
  name: string;
  location: string;
  start_time: string;
  end_time: string;
  max_capacity: number;
  attendees_count?: number;
  created_at: string;
  updated_at: string;
}

export interface Attendee {
  id: number;
  event_id: number;
  name: string;
  email: string;
  created_at: string;
  updated_at: string;
}

export interface CreateEventData {
  name: string;
  location: string;
  start_time: string;
  end_time: string;
  max_capacity: number;
}

export interface RegisterAttendeeData {
  name: string;
  email: string;
}

// API functions
export const eventApi = {
  // Get all upcoming events
  getEvents: async (): Promise<Event[]> => {
    const response = await api.get('/events');
    return response.data.data;
  },

  // Create a new event
  createEvent: async (eventData: CreateEventData): Promise<Event> => {
    const response = await api.post('/events', eventData);
    return response.data.data;
  },

  // Get event by ID
  getEvent: async (id: number): Promise<Event> => {
    const response = await api.get(`/events/${id}`);
    return response.data.data;
  },

  // Register attendee for an event
  registerAttendee: async (eventId: number, attendeeData: RegisterAttendeeData): Promise<Attendee> => {
    const response = await api.post(`/events/${eventId}/register`, attendeeData);
    return response.data.data;
  },

  // Get attendees for an event
  getEventAttendees: async (eventId: number): Promise<{ event: Event; attendees: Attendee[]; total_attendees: number; available_capacity: number }> => {
    const response = await api.get(`/events/${eventId}/attendees`);
    return response.data.data;
  },
};

export default api;
