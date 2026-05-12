/**
 * Configuration file for Revo Frontend
 * DEMO MODE: Points to the local PHP mock backend
 */

const CONFIG = {
  // Backend API URL — base origin, WITHOUT the /api suffix
  BACKEND_URL: (function() {
    var origin = window.location.origin || 'http://localhost:8080';
    return origin + '/demo/revo';
  })(),

  // Analytics (disabled for demo)
  ANALYTICS_ID: null,

  // Google auth (disabled for demo)
  GOOGLE_AUTH_ENDPOINT: null,
  GOOGLE_CLIENT_ID: null,
  
  // Support (disabled for demo)
  SUPPORT_API_URL: null,
  
  // API prefix — backendApi.js appends this to BACKEND_URL
  API_PREFIX: '/api/index.php',
  
  // Feature flags
  FEATURES: {
    USE_BACKEND: true,
    AUTO_INIT: true,
    DEBUG_MODE: false
  },
  
  // Timeouts (in milliseconds)
  TIMEOUTS: {
    HEALTH_CHECK: 3000,
    API_REQUEST: 10000,
    SUPPORT_REQUEST: 8000
  },
  
  // Get full API URL
  getApiUrl() {
    return this.BACKEND_URL + this.API_PREFIX;
  },
  
  // Check if backend should be used
  shouldUseBackend() {
    return this.FEATURES.USE_BACKEND;
  }
};

// Make config available globally
if (typeof window !== 'undefined') {
  window.REVO_CONFIG = CONFIG;
}

// Export for modules
if (typeof module !== 'undefined' && module.exports) {
  module.exports = CONFIG;
}
