<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>PHP Profile</title>
  
  <!-- Qurve AI Widget Integration -->
  <!-- Update WIDGET_BASE_URL to point to your local widget server -->
  <script>
    // Configuration: Update this URL to point to your local qurve-widget-script server
    // Option 1: If using vite preview: cd qurve-widget-script && npm run build && npm run preview (default port 4173)
    // Option 2: If serving dist folder: npx http-server qurve-widget-script/dist -p 5174
    // For mobile access on same WiFi, use your computer's IP address instead of localhost
    // Find your IP: Windows: ipconfig | findstr IPv4, Mac/Linux: ifconfig or ip addr
    const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    const widgetBaseUrl = isMobile ? 'http://192.168.31.91:4173' : 'http://localhost:4173';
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
      
      const cssLink = document.getElementById('qurve-widget-css');
      const jsScript = document.getElementById('qurve-widget-js');
      
      if (cssLink) cssLink.href = cssUrl;
      if (jsScript) jsScript.src = jsUrl;
    })();
    
    // Initialize widget when DOM is ready and script is loaded
    function initializeWidget() {
      if (typeof window.initQurveAIWidget === 'function') {
        window.initQurveAIWidget({
          apiKey: 'test-api-key-php-site',
          clientName: 'PHP Test Site',
          env: 'staging',
          siteType: 'mpa',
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
      } else {
        setTimeout(initializeWidget, 500);
      }
    }
    
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function() {
        setTimeout(initializeWidget, 100);
      });
    } else {
      setTimeout(initializeWidget, 100);
    }
    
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
  <h1>PHP Profile</h1>
  <p>Each click reloads the page (server rendered).</p>
  <p><small>Widget loaded from: <span id="widget-url"></span></small></p>
  <script>
    document.getElementById('widget-url').textContent = window.QURVE_WIDGET_BASE_URL || 'http://localhost:5174';
  </script>
</body>
</html>


