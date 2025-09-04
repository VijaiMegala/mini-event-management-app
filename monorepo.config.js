// Monorepo Configuration
module.exports = {
  // Workspace configuration
  workspaces: {
    apps: ['apps/*'],
    packages: ['packages/*']
  },

  // Development configuration
  development: {
    backend: {
      port: 8000,
      host: 'localhost',
      url: 'http://localhost:8000'
    },
    frontend: {
      port: 3000,
      host: 'localhost',
      url: 'http://localhost:3000'
    }
  },

  // Docker configuration
  docker: {
    development: {
      composeFile: 'docker-compose.dev.yml',
      services: ['backend', 'frontend', 'redis', 'postgres']
    },
    production: {
      composeFile: 'docker-compose.prod.yml',
      services: ['backend', 'frontend', 'nginx', 'redis', 'postgres']
    }
  },

  // CI/CD configuration
  ci: {
    nodeVersion: '18',
    phpVersion: '8.2',
    testDatabase: 'event_management_test',
    databaseType: 'postgresql'
  },

  // Deployment configuration
  deployment: {
    staging: {
      environment: 'staging',
      url: 'https://staging.eventmanagement.com'
    },
    production: {
      environment: 'production',
      url: 'https://eventmanagement.com'
    }
  }
};
