#!/bin/bash

# Development Server Script
# Starts both backend and frontend development servers

set -e

# Colors for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

print_status() {
    echo -e "${GREEN}✓${NC} $1"
}

print_info() {
    echo -e "${YELLOW}ℹ${NC} $1"
}

# Function to handle cleanup on exit
cleanup() {
    print_info "Shutting down development servers..."
    kill $(jobs -p) 2>/dev/null || true
    exit 0
}

# Set up signal handlers
trap cleanup SIGINT SIGTERM

print_info "Starting Event Management Development Environment..."
print_info "Backend: http://localhost:8000"
print_info "Frontend: http://localhost:3000"
print_info "API Docs: http://localhost:8000/api/documentation"
print_info ""
print_info "Press Ctrl+C to stop all servers"
print_info ""

# Start backend in background
print_status "Starting Laravel backend server..."
cd apps/backend
php artisan serve --host=0.0.0.0 --port=8000 &
BACKEND_PID=$!
cd ../..

# Wait a moment for backend to start
sleep 2

# Start frontend in background
print_status "Starting Next.js frontend server..."
cd apps/frontend
npm run dev &
FRONTEND_PID=$!
cd ../..

# Wait for both processes
wait
