#!/bin/bash

# Deployment Script
# Handles deployment to different environments

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

print_status() {
    echo -e "${GREEN}✓${NC} $1"
}

print_info() {
    echo -e "${BLUE}ℹ${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}⚠${NC} $1"
}

print_error() {
    echo -e "${RED}✗${NC} $1"
}

# Function to show usage
show_usage() {
    echo "Usage: $0 [ENVIRONMENT] [OPTIONS]"
    echo ""
    echo "Environments:"
    echo "  staging     Deploy to staging environment"
    echo "  production  Deploy to production environment"
    echo ""
    echo "Options:"
    echo "  --build     Build Docker images before deployment"
    echo "  --no-cache  Build without using Docker cache"
    echo "  --help      Show this help message"
    echo ""
    echo "Examples:"
    echo "  $0 staging --build"
    echo "  $0 production --no-cache"
}

# Function to build Docker images
build_images() {
    local environment=$1
    local no_cache=$2
    
    print_info "Building Docker images for $environment environment..."
    
    local build_args=""
    if [ "$no_cache" = true ]; then
        build_args="--no-cache"
    fi
    
    # Build backend image
    print_status "Building backend image..."
    docker build -t event-management-backend:$environment $build_args -f apps/backend/Dockerfile.prod .
    
    # Build frontend image
    print_status "Building frontend image..."
    docker build -t event-management-frontend:$environment $build_args -f apps/frontend/Dockerfile.prod .
    
    print_status "Docker images built successfully!"
}

# Function to deploy to staging
deploy_staging() {
    print_info "Deploying to staging environment..."
    
    # Stop existing containers
    docker-compose -f docker-compose.dev.yml down || true
    
    # Start staging environment
    docker-compose -f docker-compose.dev.yml up -d
    
    print_status "Staging deployment completed!"
    print_info "Backend: http://localhost:8000"
    print_info "Frontend: http://localhost:3000"
}

# Function to deploy to production
deploy_production() {
    print_info "Deploying to production environment..."
    
    # Stop existing containers
    docker-compose -f docker-compose.prod.yml down || true
    
    # Start production environment
    docker-compose -f docker-compose.prod.yml up -d
    
    print_status "Production deployment completed!"
    print_info "Application: http://localhost"
}

# Function to run tests before deployment
run_tests() {
    print_info "Running tests before deployment..."
    
    # Run backend tests
    print_status "Running backend tests..."
    cd apps/backend
    php artisan test
    cd ../..
    
    # Run frontend tests
    print_status "Running frontend tests..."
    cd apps/frontend
    npm run test
    cd ../..
    
    print_status "All tests passed!"
}

# Main deployment function
main() {
    local environment=""
    local build=false
    local no_cache=false
    
    # Parse arguments
    while [[ $# -gt 0 ]]; do
        case $1 in
            staging|production)
                environment=$1
                shift
                ;;
            --build)
                build=true
                shift
                ;;
            --no-cache)
                no_cache=true
                shift
                ;;
            --help)
                show_usage
                exit 0
                ;;
            *)
                print_error "Unknown option: $1"
                show_usage
                exit 1
                ;;
        esac
    done
    
    # Check if environment is provided
    if [ -z "$environment" ]; then
        print_error "Environment is required!"
        show_usage
        exit 1
    fi
    
    # Run tests
    run_tests
    
    # Build images if requested
    if [ "$build" = true ]; then
        build_images $environment $no_cache
    fi
    
    # Deploy based on environment
    case $environment in
        staging)
            deploy_staging
            ;;
        production)
            deploy_production
            ;;
        *)
            print_error "Invalid environment: $environment"
            exit 1
            ;;
    esac
    
    print_status "Deployment completed successfully!"
}

# Run main function
main "$@"
