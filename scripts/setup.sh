#!/bin/bash

# Event Management Monorepo Setup Script
# This script sets up the development environment for the entire monorepo

set -e

echo "🚀 Setting up Event Management Monorepo..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}✓${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}⚠${NC} $1"
}

print_error() {
    echo -e "${RED}✗${NC} $1"
}

# Check if required tools are installed
check_requirements() {
    print_status "Checking requirements..."
    
    # Check Node.js
    if ! command -v node &> /dev/null; then
        print_error "Node.js is not installed. Please install Node.js 18+ first."
        exit 1
    fi
    
    # Check npm
    if ! command -v npm &> /dev/null; then
        print_error "npm is not installed. Please install npm first."
        exit 1
    fi
    
    # Check PHP
    if ! command -v php &> /dev/null; then
        print_error "PHP is not installed. Please install PHP 8.2+ first."
        exit 1
    fi
    
    # Check Composer
    if ! command -v composer &> /dev/null; then
        print_error "Composer is not installed. Please install Composer first."
        exit 1
    fi
    
    print_status "All requirements are satisfied!"
}

# Install root dependencies
install_root_deps() {
    print_status "Installing root dependencies..."
    npm install
}

# Setup backend
setup_backend() {
    print_status "Setting up backend (Laravel)..."
    
    cd apps/backend
    
    # Install PHP dependencies
    composer install
    
    # Copy environment file
    if [ ! -f .env ]; then
        cp .env.example .env
        print_status "Created .env file from .env.example"
    else
        print_warning ".env file already exists, skipping..."
    fi
    
    # Generate application key
    php artisan key:generate
    
    # Create PostgreSQL database (if using local PostgreSQL)
    # Note: For Docker setup, database is created automatically
    
    # Run migrations
    php artisan migrate
    
    # Seed database
    php artisan db:seed
    
    print_status "Backend setup completed!"
    cd ../..
}

# Setup frontend
setup_frontend() {
    print_status "Setting up frontend (Next.js)..."
    
    cd apps/frontend
    
    # Install dependencies
    npm install
    
    print_status "Frontend setup completed!"
    cd ../..
}

# Create development scripts
create_dev_scripts() {
    print_status "Creating development scripts..."
    
    # Make scripts executable
    chmod +x scripts/*.sh
    
    print_status "Development scripts created!"
}

# Main setup function
main() {
    echo "Starting Event Management Monorepo setup..."
    echo "=========================================="
    
    check_requirements
    install_root_deps
    setup_backend
    setup_frontend
    create_dev_scripts
    
    echo ""
    echo "🎉 Setup completed successfully!"
    echo ""
    echo "To start development:"
    echo "  npm run dev"
    echo ""
    echo "To start with Docker:"
    echo "  npm run docker:dev"
    echo ""
    echo "Backend will be available at: http://localhost:8000"
    echo "Frontend will be available at: http://localhost:3000"
    echo "API Documentation: http://localhost:8000/api/documentation"
}

# Run main function
main "$@"
