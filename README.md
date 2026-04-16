# PromptNhanh – AI Prompt Library for Vietnamese Users

**Your go-to marketplace for high-quality AI prompts. Discover, collect, and unlock powerful ChatGPT, Claude, and Gemini prompts designed for work, learning, and creativity.**

<div align="center">

[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-^8.2-777BB4?style=flat-square&logo=php)](https://www.php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.1-38B2AC?style=flat-square&logo=tailwind-css)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

</div>

---

## 📋 Overview

**PromptNhanh** is a comprehensive AI prompt marketplace and browser extension ecosystem tailored for Vietnamese users. The platform enables creators to publish high-quality AI prompts, helps users discover and organize them, and provides seamless integration with popular AI tools like ChatGPT, Claude, and Google Gemini.

The platform consists of three interconnected products:
- **Web Application**: Browse, search, purchase, and manage prompts
- **Browser Extension** (Chrome, Manifest V3): Quick access to prompts directly in AI interfaces
- **Admin Panel**: Content moderation, user management, and analytics

---

## ✨ Key Features

### For Users
- 🔍 **Smart Search & Discovery**: Find prompts by category, difficulty level, tags, and AI-powered semantic search
- 💰 **Flexible Subscription Plans**: Multiple tiers with different download limits and features
- 📚 **Personal Collections**: Save and organize favorite prompts
- ⭐ **Community Ratings & Reviews**: See peer feedback on prompt quality
- 🎯 **One-Click Usage**: Copy prompts directly to clipboard
- 🔐 **Creator Followers**: Follow creators to stay updated on new content
- 📊 **Leaderboard**: Discover top creators and trending prompts
- 🌍 **Multi-language Support**: Vietnamese and English interfaces

### For Creators
- 📤 **Easy Publishing**: Submit prompt combos with variables and structured content
- 💵 **Monetization**: Earn commission when users unlock "pro" prompts
- 🤖 **AI-Powered Quality Scoring**: Automatic evaluation and suggestions via Google Gemini
- 📈 **Performance Analytics**: Track views, downloads, and ratings
- ✅ **Community Review Process**: Content moderation and approval workflow
- 🏆 **Creator Profile**: Build reputation through follower count and ratings

### For Administrators
- 🔧 **Content Management**: Review, approve, or reject community submissions
- 👥 **User Management**: Manage roles, permissions, and user accounts
- 💳 **Payment Management**: Process bank transfers and verify transactions
- 📊 **Platform Analytics**: Monitor usage trends and revenue metrics
- ⚙️ **System Configuration**: Manage subscription plans and pricing

### Browser Extension
- 🚀 **Quick Access**: Sidebar/popup with prompt suggestions while using AI tools
- 🔐 **API Token System**: Secure authentication for extension-to-backend communication
- 📝 **Smart Fill**: Automatically populate prompt variables
- 🤖 **Ask AI**: Get prompt suggestions directly from extension
- ⭐ **Quality Scoring**: Evaluate prompts on-the-fly
- 🔄 **CORS-Safe API**: Optimized for browser extension restrictions

---

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 11 (PHP 8.2+)
- **Database**: MySQL 8
- **Cache**: Redis
- **Authentication**: Laravel Breeze + Social OAuth (Google, GitHub, etc.)
- **Queue Jobs**: For async processing (payment verification, notifications)
- **AI Integration**: Google Gemini API

### Frontend
- **Templating**: Blade + Livewire for real-time components
- **Styling**: Tailwind CSS 3.1 with utility-first design
- **Interactivity**: Alpine.js + Axios
- **Build Tool**: Vite 7

### Browser Extension
- **Manifest**: Chrome V3 (Chromium-based browsers)
- **API Communication**: REST endpoints with CORS handling
- **Authentication**: Token-based (ExtensionToken model)

### DevOps & Tools
- **Package Manager**: Composer + npm
- **Testing**: PHPUnit 11.5+ , Mockery
- **Code Quality**: Laravel Pint
- **Email**: SMTP configured
- **Localization**: Laravel Localization (mcamara/laravel-localization)
- **Permissions**: Spatie Laravel Permission

---

## 📂 Project Structure

```
c:\laragon\www\promptnhanh/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Route handlers
│   │   ├── Middleware/           # Auth, CORS, subscription checks
│   │   └── Requests/             # Form validation
│   ├── Models/                   # Eloquent models (User, Combo, Plan, etc.)
│   ├── Services/                 # Business logic services
│   │   ├── GeminiAssistantService.php         # AI quality scoring
│   │   ├── GeminiRecommendationService.php    # Prompt suggestions
│   │   ├── PaymentService.php                 # Payment processing
│   │   ├── BankTransferSyncService.php        # Bank verification
│   │   ├── SubscriptionService.php            # Subscription logic
│   │   └── DownloadService.php                # Download tracking
│   ├── Notifications/            # Email notifications
│   └── Providers/                # Service providers
├── routes/
│   ├── web.php                   # Web routes (UI + API)
│   ├── auth.php                  # Authentication routes
│   └── console.php               # Artisan commands
├── database/
│   ├── migrations/               # Database schema
│   ├── factories/                # Test data factories
│   └── seeders/                  # Database seeders
├── resources/
│   ├── views/                    # Blade templates
│   ├── css/                      # Tailwind configuration
│   └── js/                       # Alpine.js components
├── tests/                        # PHPUnit tests
├── config/                       # Configuration files
├── bootstrap/                    # Application bootstrapping
├── public/                       # Publicly accessible files
└── storage/                      # Logs, cache, uploads
```

### Core Models

| Model | Purpose |
|-------|---------|
| `User` | User accounts with roles (user, creator, admin) |
| `Combo` | Grouped prompts (e.g., "Writing" with 5 related prompts) |
| `Prompt` | Individual prompts within a combo |
| `PromptVariable` | Variables in prompts (e.g., `{$topic}`, `{$audience}`) |
| `Plan` | Subscription tiers with pricing and feature limits |
| `Subscription` | User's active subscription status |
| `Order` | Payment transactions from users |
| `Collection` | User's saved prompt collections |
| `Category` | Prompt categories (e.g., Marketing, Code, Education) |
| `Tag` | Tags for filtering and discovery |
| `Review` | User ratings and reviews of combos |
| `DownloadLog` | Tracks prompt access for analytics |
| `ExtensionToken` | API tokens for browser extension authentication |

---

## 🔄 How It Works

### User Journey
1. **Discovery**: User visits the web app, explores prompts by category or uses search
2. **Purchase**: Selects a subscription plan based on download needs
3. **Access**: Downloads or copies prompts; variables are auto-filled if provided
4. **Usage**: Pastes prompts into ChatGPT/Claude/Gemini
5. **Review**: Rates and reviews prompts to help creators improve

### Creator Journey
1. **Submit**: Creates a combo with structured prompts via dashboard
2. **Review**: Admin reviews for quality and appropriateness
3. **Publish**: Approved prompts go live on marketplace
4. **Earn**: Receives commission when users (paid subscribers) unlock "pro" combos
5. **Improve**: Checks analytics and iterates based on ratings

### Payment Flow
1. User selects a plan and initiates checkout
2. Backend generates a bank transfer request (via VNPay/MoMo/ZaloPay APIs)
3. `BankTransferSyncService` periodically verifies transaction status
4. On confirmation, `SubscriptionService` activates the subscription
5. Notifications are sent; user gains download access

### AI Integration
- **Quality Scoring**: When creators submit prompts, `GeminiAssistantService` evaluates them (0–10 scale)
- **Recommendations**: `GeminiRecommendationService` suggests related prompts
- **Suggestions**: `GeminiSuggestionService` auto-generates metadata and tags

---

## 🚀 Getting Started

### Prerequisites
- **PHP**: 8.2 or higher
- **Composer**: Latest version
- **Node.js**: 18+ with npm or yarn
- **MySQL**: 8.0+
- **Redis**: Optional (for caching and queues)

### Installation

#### 1. Clone or Extract Repository
```bash
cd c:\laragon\www\promptnhanh
```

#### 2. Install Dependencies
```bash
composer install
npm install
```

#### 3. Configure Environment
Copy `.env.example` to `.env` and update configuration:
```bash
cp .env.example .env
```

Edit `.env` with your settings:
```env
APP_NAME="PromptNhanh"
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=promptnhanh
DB_USERNAME=root
DB_PASSWORD=

# Google Gemini API for AI features
GEMINI_API_KEY=your_gemini_api_key

# Payment Gateway
PAYMENT_GATEWAY=vnpay  # or momo, zaopay
VNPAY_MERCHANT_ID=your_merchant_id
VNPAY_HASH_SECRET=your_hash_secret

# Mail Configuration
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
```

#### 4. Generate Application Key
```bash
php artisan key:generate
```

#### 5. Create Database
```bash
mysql -u root -p
CREATE DATABASE promptnhanh;
EXIT;
```

#### 6. Run Migrations
```bash
php artisan migrate --force
```

#### 7. Seed Sample Data (Optional)
```bash
php artisan db:seed
```

#### 8. Build Frontend Assets
```bash
npm run build
```

#### 9. Start the Application

**Option A: Development Mode with Auto Reload**
```bash
composer run dev
```
This runs:
- Laravel dev server (port 8000)
- Queue worker for async jobs
- Pail logs viewer
- Vite dev server (port 5173) for frontend HMR

**Option B: Manual Start (Separate Terminals)**

Terminal 1 - Laravel Server:
```bash
php artisan serve
```

Terminal 2 - Queue Worker:
```bash
php artisan queue:listen --tries=1 --timeout=0
```

Terminal 3 - Frontend Development:
```bash
npm run dev
```

### Verify Installation
- Open `http://localhost:8000` in your browser
- Register a new account
- Create a sample combo from the dashboard
- Verify email (if email is configured)

---

## 📖 Usage

### Web Application

#### Browse Prompts
```
GET http://localhost:8000/explore
```
- Filter by category: `/category/{slug}`
- View combo details: `/combo/{slug}`

#### Create Combo (Creator)
```
POST http://localhost:8000/dashboard/submit
```
Submit a combo with:
- Title and description
- Thumbnail image
- Category and tags
- Variable definitions
- Individual prompts

#### Purchase Subscription
```
POST http://localhost:8000/checkout/{plan_slug}
Payload: { "paymentMethod": "bank_transfer" }
```

#### Download/Unlock Combo
```
POST http://localhost:8000/combo/{slug}/unlock
Middleware: check.subscription, check.daily.download
```

#### View User Profile
```
GET http://localhost:8000/creator/{username}
```

### Browser Extension API

The extension communicates with the backend via CORS-safe endpoints:

#### Search Prompts
```
GET /api/ext/search?q=ChatGPT&limit=5
```

#### Get Combo Details
```
GET /api/ext/combo/{slug}
```

#### Fill Prompt Variables
```
POST /api/ext/fill-variables
Payload: { "promptIds": [1,2,3], "variables": { "topic": "AI" } }
```

#### Premium Features (Requires Token)
```
POST /api/ext/smart-fill
POST /api/ext/ask-ai
POST /api/ext/quality-score
Header: Authorization: Bearer {extension_token}
```

#### Get Extension User Info
```
GET /api/ext/me
Header: Authorization: Bearer {extension_token}
```

### Admin Panel

Access admin routes at `/admin/combos` to:
- Review pending submissions
- Approve or reject combos
- Update status (published, archived, banned)
- View moderation queue

---

## ⚙️ Configuration

### Environment Variables

| Variable | Purpose | Example |
|----------|---------|---------|
| `APP_NAME` | Application name | `PromptNhanh` |
| `APP_URL` | Base URL | `https://promptnhanh.com` |
| `GEMINI_API_KEY` | Google Gemini API key | `your_api_key_here` |
| `DB_*` | Database credentials | See `.env.example` |
| `REDIS_*` | Redis connection | `redis://127.0.0.1:6379` |
| `MAIL_*` | Email SMTP settings | Configure for notifications |
| `PAYMENT_GATEWAY` | Payment provider | `vnpay`, `momo`, `zalopay` |

### Subscription Plans

Plans are seeded in `database/seeders/DatabaseSeeder.php`:

```php
Plan::create([
    'name' => 'Pro',
    'slug' => 'pro',
    'price' => 99000, // VND
    'duration_days' => 30,
    'daily_download_limit' => 10,
    'features' => ['priority_support', 'early_access', 'ad_free'],
    'is_popular' => true,
    'is_active' => true,
]);
```

### Pagination
Default per-page limit for combos: **20** (configurable in environment or model)

### Cache
- Uses Redis for session and cache storage
- Cache key prefix: `promptnhanh_`
- TTL for cached queries: 1 hour

---

## 🔮 Future Improvements

### Short Term (v1.1–1.2)
- **Semantic Search**: Implement vector embeddings for content-based search
- **Combo Templates**: Pre-filled combo creation wizard
- **Batch Processing**: Allow creators to upload multiple prompts via CSV
- **Analytics Dashboard**: Detailed metrics for creators (views, earnings, ratings)
- **Email Notifications**: Digest emails for new combos, reviews, revenue updates

### Medium Term (v2.0)
- **Mobile App**: Native iOS/Android apps with offline prompt access
- **Marketplace Ratings**: More sophisticated rating algorithm (weighted by reviewer credibility)
- **Affiliate Program**: Revenue sharing for marketers and promoters
- **Integration API**: Allow third-party platforms to embed prompts
- **Multi-language Support**: Expand beyond Vietnamese and English

### Long Term (v3.0)
- **AI-Powered Personalization**: ML model for recommendation engine
- **Creator Collaboration**: Co-authored prompt editing
- **Community Forums**: Discussions and guides
- **Prompt Versioning**: Track changes and allow rollback
- **On-Premise Deployment**: Self-hosted option for enterprises

---

## 📝 Notes & Assumptions

### Key Assumptions
1. **Default Language**: Vietnamese (UI defaults to `/vi`), with English as secondary
2. **Payment Model**: Bank transfers verified automatically; no card-based payments initially
3. **Creator Commission**: Only "pro" prompts earn commission (configurable per combo)
4. **Role Types**: `user`, `creator`, `admin` (managed via Spatie Permission roles)
5. **Browser Extension**: Chrome/Chromium only; Firefox/Safari support deferred
6. **AI Optional**: If Gemini API key is missing, app falls back to manual quality scores

### Limitations & Notes
- **Extension CORS**: Endpoints under `/api/ext` have relaxed CORS for extension compatibility
- **Rate Limiting**: Extension API has stricter rate limits (90 req/min) to prevent abuse
- **Download Limits**: Enforced per subscription tier; resets daily at midnight UTC
- **Email Verification**: Users must verify email to unlock "pro" features
- **Admin Approval**: All user-submitted combos require admin review before publishing
- **Localization**: Uses query string parameter `/path?locale=en` or cookie-based detection
- **Social Auth**: Currently supports Google and GitHub; others via Socialite
- **Storage**: Files (thumbnails, etc.) default to `storage/app/public`

### Performance Considerations
- **Caching**: Combos list cached for 1 hour; clear on update
- **Pagination**: Infinity scroll with cursor-based pagination
- **Image Optimization**: Thumbnails compressed server-side via intervention/image
- **Database Indexing**: Composite indexes on (category_id, status), (user_id, created_at)

---

## 🤝 Contributing

Contributions are welcome! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a pull request

### Development Standards
- Follow [PSR-12](https://www.php-fig.org/psr/psr-12/) code style (enforce with `composer pint`)
- Write tests for new features
- Update documentation and README
- Keep commits atomic and meaningful

---

## 📄 License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE) file for details.

---

## 📞 Support & Contact

- **Email**: support@promptnhanh.com
- **Issues**: [GitHub Issues](https://github.com/your-org/promptnhanh/issues)
- **Documentation**: [Full Docs](https://docs.promptnhanh.com)
- **Community**: Join our Discord for discussions

---

## 🙏 Acknowledgments

- **Laravel Community**: For the fantastic framework and ecosystem
- **Tailwind CSS**: For beautiful utility-first styling
- **Google Gemini**: For powerful AI capabilities
- **Contributors**: All developers who've contributed to this project

---

**Made with ❤️ by the PromptNhanh Team | © 2026**
