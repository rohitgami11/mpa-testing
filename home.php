<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>PHP Home</title>
  
  <!-- Qurve AI Widget Integration -->
  <!-- Update WIDGET_BASE_URL to point to your local widget server -->
  <script>
    // Configuration: Update this URL to point to your local qurve-widget-script server
    // Option 1: If using vite preview: cd qurve-widget-script && npm run build && npm run preview (default port 4173)
    // Option 2: If serving dist folder: npx http-server qurve-widget-script/dist -p 5174
    // For mobile access on same WiFi, use your computer's IP address instead of localhost
    // Find your IP: Windows: ipconfig | findstr IPv4, Mac/Linux: ifconfig or ip addr
    const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    const widgetBaseUrl = "https://qurve-widget-testing.netlify.app";
    window.QURVE_WIDGET_BASE_URL = widgetBaseUrl;
  </script>
  
  <!-- Qurve AI Widget CSS -->
  <link rel="stylesheet" id="qurve-widget-css" type="text/css">
  
  <!-- Polyfill for process -->
  <script>
    window.process = { env: { NODE_ENV: 'production' } };
  </script>
  
  <!-- Qurve AI Widget JS -->
  <script id="qurve-widget-js" type="text/javascript" defer></script>
  
  <script type="text/javascript">
    // Dynamically set widget URLs based on configuration
    (function() {
      const baseUrl = window.QURVE_WIDGET_BASE_URL || 'http://localhost:4173';
      const cssUrl = baseUrl + '/vite-project.css';
      const jsUrl = baseUrl + '/qurve-ai-widget.js';
      
      console.log('[Widget Loader] Base URL:', baseUrl);
      console.log('[Widget Loader] CSS URL:', cssUrl);
      console.log('[Widget Loader] JS URL:', jsUrl);
      
      const cssLink = document.getElementById('qurve-widget-css');
      const jsScript = document.getElementById('qurve-widget-js');
      
      if (cssLink) {
        cssLink.href = cssUrl;
        cssLink.onerror = function() {
          console.error('[Widget Loader] Failed to load CSS from:', cssUrl);
        };
        cssLink.onload = function() {
          console.log('[Widget Loader] CSS loaded successfully');
        };
      }
      
      if (jsScript) {
        jsScript.src = jsUrl;
        jsScript.onerror = function() {
          console.error('[Widget Loader] Failed to load JS from:', jsUrl);
          console.error('[Widget Loader] Make sure the widget server is running at:', baseUrl);
          console.error('[Widget Loader] Try opening this URL directly:', jsUrl);
        };
        jsScript.onload = function() {
          console.log('[Widget Loader] JS loaded successfully');
          console.log('[Widget Loader] initQurveAIWidget available:', typeof window.initQurveAIWidget);
          // Try to initialize immediately after script loads
          setTimeout(initializeWidget, 200);
        };
      }
    })();
    
    // Track initialization attempts
    let initAttempts = 0;
    const maxInitAttempts = 20; // Try for 10 seconds (20 * 500ms)
    
    // Initialize widget when DOM is ready and script is loaded
    function initializeWidget() {
      initAttempts++;
      
      if (typeof window.initQurveAIWidget === 'function') {
        console.log('[Widget Loader] Initializing widget... (attempt ' + initAttempts + ')');
        try {
          // Check if container already exists (prevent double initialization)
          let container = document.getElementById('qurve-ai-widget-container');
          if (container) {
            console.log('[Widget Loader] Container already exists, skipping initialization');
            return;
          }
          
          window.initQurveAIWidget({
            apiKey: 'd59b4c6428382c0d84f632d906c3c491d33d6d69626c094904411328b934e18de0f7d94b899c18e31e6ee1054de9f8b33f78b6d0f063eca029c0849ac7c40914', // Replace with your actual API key
            clientName: 'PHP Test Site',
            env: 'staging',
            siteType: 'mpa', // Multi-page application
            colorPalette: {
              primary: '#17424B',
              secondary: '#F7F9FA',
              background: '#FFFFFF',
              aibackground: '#FFFFFF',
              aiprimary: '#17424B',
              text: '#222B32',
              accent: '#2563A6'
            },
            showNavigationControl: false,
            design: 0,
            lead: false
          });
          
          console.log('[Widget Loader] Widget initialized successfully');
          
          // Verify container was created
          setTimeout(function() {
            container = document.getElementById('qurve-ai-widget-container');
            if (container) {
              console.log('[Widget Loader] ✓ Widget container created successfully');
              console.log('[Widget Loader] Container:', container);
            } else {
              console.error('[Widget Loader] ✗ Widget container was NOT created!');
            }
          }, 500);
          
        } catch (error) {
          console.error('[Widget Loader] Error initializing widget:', error);
          console.error('[Widget Loader] Error stack:', error.stack);
        }
      } else {
        if (initAttempts < maxInitAttempts) {
          console.warn('[Widget Loader] initQurveAIWidget not available yet. Retrying... (attempt ' + initAttempts + '/' + maxInitAttempts + ')');
          // Retry after a short delay
          setTimeout(initializeWidget, 500);
        } else {
          console.error('[Widget Loader] ✗ Failed to initialize widget after ' + maxInitAttempts + ' attempts');
          console.error('[Widget Loader] Make sure:');
          console.error('[Widget Loader] 1. The widget server is running at:', baseUrl);
          console.error('[Widget Loader] 2. The JS file is accessible:', jsUrl);
          console.error('[Widget Loader] 3. There are no CORS errors in the console');
        }
      }
    }
    
    // Try to initialize when DOM is ready
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function() {
        // Wait a bit for the deferred script to load
        setTimeout(initializeWidget, 100);
      });
    } else {
      // DOM already loaded
      setTimeout(initializeWidget, 100);
    }
    
    // Also try when script loads (for deferred scripts)
    window.addEventListener('load', function() {
      setTimeout(initializeWidget, 100);
    });
  </script>
</head>
<body>
  <nav>
    <a href="/home.php">Home</a> |
    <a href="/contact.php">Contact</a> |
    <a href="/profile.php">Profile</a>
  </nav>
  <h1>PHP Home</h1>
  <p>Each click reloads the page (server rendered).</p>
  <p><small>Widget loaded from: <span id="widget-url"></span></small></p>
  
  <!-- Debug Info -->
  <div id="debug-info" style="margin-top: 20px; padding: 10px; background: #f0f0f0; border: 1px solid #ccc; font-size: 12px;">
    <h3>Widget Debug Info:</h3>
    <div id="debug-status">Checking...</div>
  </div>
  
  <script>
    document.getElementById('widget-url').textContent = window.QURVE_WIDGET_BASE_URL || 'http://localhost:4173';
    
    // Debug function to check widget status
    function checkWidgetStatus() {
      const debugDiv = document.getElementById('debug-status');
      const status = [];
      
      // Check if script loaded
      status.push('Script loaded: ' + (typeof window.initQurveAIWidget === 'function' ? '✓ YES' : '✗ NO'));
      
      // Check if container exists
      const container = document.getElementById('qurve-ai-widget-container');
      status.push('Container exists: ' + (container ? '✓ YES' : '✗ NO'));
      
      if (container) {
        status.push('Container children: ' + container.children.length);
        status.push('Container innerHTML length: ' + container.innerHTML.length);
      }
      
      // Check CSS
      const cssLink = document.getElementById('qurve-widget-css');
      if (cssLink) {
        status.push('CSS href: ' + cssLink.href);
        status.push('CSS loaded: ' + (cssLink.sheet ? '✓ YES' : '✗ NO'));
      }
      
      // Check JS
      const jsScript = document.getElementById('qurve-widget-js');
      if (jsScript) {
        status.push('JS src: ' + jsScript.src);
        status.push('JS loaded: ' + (jsScript.complete ? '✓ YES' : '✗ NO'));
      }
      
      debugDiv.innerHTML = status.join('<br>');
    }
    
    // Check status periodically
    setInterval(checkWidgetStatus, 1000);
    checkWidgetStatus();
    
    // Also check when window loads
    window.addEventListener('load', function() {
      setTimeout(checkWidgetStatus, 2000);
    });
  </script>
</body>
</html>


