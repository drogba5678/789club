# 789 Club PHP Project

A Vietnamese gaming website built with plain PHP, featuring user authentication, game interface, and mobile app downloads.

## 🚀 Quick Start

### Prerequisites
- **PHP 7.4+** (tested with PHP 8.4.10)
- **Node.js** and **npm** (for asset building)
- **Redis** (optional - fallback provided for development)

### Installation Steps

1. **Clone/Download the project**
   ```bash
   cd /path/to/your/project
   ```

2. **Install Node.js dependencies**
   ```bash
   npm install
   ```

3. **Build assets**
   ```bash
   npm run build
   ```

4. **Start the development server**
   ```bash
   php -S localhost:8000 -t public
   ```

5. **Open your browser**
   Navigate to: `http://localhost:8000`

## 📁 Project Structure

```
789/
├── api/                    # API endpoints
│   ├── login.php          # User authentication
│   ├── register.php       # User registration
│   └── get-captcha.php    # Captcha generation
├── config/                # Configuration files
│   ├── config.php         # Main configuration
│   ├── conf.json          # Local development config
│   ├── csrf.php           # CSRF protection
│   ├── aff.php            # Affiliate settings
│   └── func.php           # Utility functions
├── css/                   # Source CSS files
├── js/                    # Source JavaScript files
├── public/                # Web root directory
│   ├── index.php          # Main entry point
│   ├── build/             # Compiled assets
│   ├── images/            # Static images
│   └── vendor/            # Third-party libraries
├── package.json           # Node.js dependencies
├── gulpfile.js            # Asset compilation
└── README.md              # This file
```

## 🔧 Configuration

### Environment Setup
The project uses local configuration files:

- **`config/conf.json`** - API endpoints and settings
- **`config/config.php`** - Main application configuration
- **`config/aff.php`** - Affiliate and tracking settings

### Web Game URL Configuration
- **Current URL**: `play.789.club` (without protocol)
- **JavaScript adds**: `https://` prefix automatically
- **Final URL**: `https://play.789.club`
- **Configuration Files Updated**:
  - `config/conf.json` - `wg` property
  - `config/config.php` - `wg` and `urlWebGame` properties
  - `public/index.php` - Fallback configuration
- **Usage**: Used for "Play Web" button functionality
- **Fix**: Removed double `https://` issue by storing domain only

### Database
**No database required!** This project uses:
- **Redis** for session management (optional)
- **External APIs** for authentication
- **File-based configuration**

## 🌐 Available Routes

### Main Pages
- **`/`** - Homepage (789 Club landing page)
- **`/gioi-thieu`** - About page
- **`/khuyen-mai`** - Promotions page
- **`/tin-tuc`** - News page
- **`/chinh-sach-bao-mat`** - Privacy policy

### API Endpoints
- **`POST /api/login.php`** - User login
- **`POST /api/register.php`** - User registration
- **`GET /api/get-captcha.php`** - Captcha generation

## 🛠️ Development Commands

### Asset Building
```bash
# Build all assets (CSS/JS)
npm run build

# Watch for changes and rebuild automatically
npm run dev
```

### Server Management
```bash
# Start development server
php -S localhost:8000 -t public

# Stop server (Ctrl+C)
```

## 🔍 Troubleshooting

### Common Issues

1. **"Class Redis not found"**
   - The project includes a fallback for when Redis extension is not available
   - No action needed - it will work with in-memory storage

2. **"mcrypt_encrypt() deprecated"**
   - Fixed: Updated to use `openssl_encrypt()`
   - No action needed

3. **API returns HTML instead of JSON**
   - Fixed: Created symbolic link for API access
   - No action needed

4. **"Imagick not found" (Captcha)**
   - The captcha feature requires ImageMagick extension
   - Not critical for basic functionality
   - Install with: `pecl install imagick` (optional)

5. **"[Meta Pixel] - Invalid PixelID: null"**
   - Fixed: Added Facebook Pixel ID to configuration
   - Facebook Pixel ID: `568897003695546`
   - Disabled for localhost development to prevent errors
   - No action needed

6. **"[LiveChat] Current domain is not added to the allowed domains"**
   - Fixed: Disabled LiveChat for localhost development
   - LiveChat will only load on production domains
   - No action needed

7. **"Unmuting failed and the element was paused"**
   - This is a browser security feature preventing autoplay with sound
   - Normal behavior - users need to interact with the page first
   - No action needed

8. **"ERR_NAME_NOT_RESOLVED" for external API calls**
   - Fixed: Disabled external API calls on localhost development
   - External services (ipa4.xeui.live, ipa6.xeui.live) are disabled for localhost
   - No action needed

9. **"[Meta Pixel] - Invalid PixelID: null"**
   - Fixed: Added proper validation for Facebook Pixel ID
   - Enhanced conditional logic to prevent null Pixel ID initialization
   - Added JavaScript validation to ensure Pixel ID is valid before initialization
   - No action needed

10. **"Unmuting failed and the element was paused"**
    - Fixed: Added `autoplay` attribute to video element
    - Video element now has: `autoplay muted playsinline`
    - Added comprehensive JavaScript to ensure all video elements are muted
    - Includes MutationObserver to handle dynamically created video elements
    - Video player configuration has `muted: true` and `automute: true`
    - Browser autoplay policies are fully compliant
    - No action needed

### Port Conflicts
If port 8000 is in use, use a different port:
```bash
php -S localhost:8080 -t public
```

## 📱 Features

- **Responsive Design** - Works on desktop and mobile
- **User Authentication** - Login/Register system
- **Game Interface** - Video player and game controls
- **Social Integration** - Telegram, Facebook links
- **Mobile App Downloads** - iOS/Android app links
- **Live Chat** - Customer support integration
- **SEO Optimized** - Meta tags and structured data

## 🔒 Security Features

- **CSRF Protection** - Token-based request validation
- **Input Validation** - Server-side data validation
- **Secure Headers** - Content security policies
- **Encryption** - AES-128 encryption for sensitive data

## 📊 Tracking & Analytics

- **Google Tag Manager** - ID: `GTM-5GNDBCH`
- **Facebook Pixel** - ID: `568897003695546` (disabled on localhost)
- **LiveChat** - Customer support integration (disabled on localhost)
- **MgSensor** - Additional tracking service

### Development vs Production
- **Localhost Development**: Tracking services are disabled to prevent errors
- **Production**: All tracking services are enabled and functional

## 🌍 Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge

## 📄 License

This project is proprietary software.

## 🆘 Support

For technical issues:
1. Check the troubleshooting section above
2. Verify all prerequisites are installed
3. Ensure the development server is running
4. Check browser console for JavaScript errors

---

**Happy coding! 🎮** 