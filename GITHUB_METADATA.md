# GitHub Repository Metadata

## 📌 One-Liner Description

**AI Prompt Marketplace for Vietnamese Users** – Discover, collect, and monetize high-quality ChatGPT, Claude, and Gemini prompts with a browser extension and subscription platform.

---

## 🏷️ Repository Tags/Topics

- `ai-prompts`
- `chatgpt`
- `claude`
- `gemini`
- `marketplace`
- `laravel`
- `laravel-11`
- `tailwind-css`
- `alpine-js`
- `browser-extension`
- `chrome-extension`
- `vietnamese`
- `multi-language`
- `prompt-library`
- `subscription-based`
- `creator-economy`
- `payment-integration`
- `gemini-api`

---

## 👥 Target Audience

| Group | Description |
|-------|-------------|
| **End Users** | Vietnamese Gen Z & Millennials seeking AI productivity tools |
| **Creators** | Content creators, developers, writers monetizing their expertise |
| **Businesses** | Organizations needing managed AI prompt libraries |
| **Developers** | Those building on top or forking for customization |

---

## 📊 Repository Statistics

| Category | Details |
|----------|---------|
| **Primary Language** | PHP (Laravel framework) |
| **Secondary Languages** | JavaScript, HTML, CSS |
| **Total Models** | 13 core Eloquent models |
| **Database Migrations** | 20+ migration files |
| **Service Classes** | 7 core business logic services |
| **API Endpoints** | 15+ RESTful routes |
| **Frontend Components** | Alpine.js + Livewire interactive components |

---

## 🔧 Core Technologies

### Backend Stack
- **Framework**: Laravel 11.0+
- **PHP Version**: 8.2+
- **Database**: MySQL 8.0+
- **Cache**: Redis
- **Job Queue**: Laravel Queue (database/Redis driver)
- **Localization**: mcamara/laravel-localization
- **Permissions**: spatie/laravel-permission
- **Authentication**: Laravel Breeze
- **OAuth**: Laravel Socialite

### Frontend Stack
- **CSS Framework**: Tailwind CSS 3.1
- **JavaScript Framework**: Alpine.js 3.x
- **Live Components**: Livewire
- **HTTP Client**: Axios
- **Build Tool**: Vite 7
- **Task Runner**: npm/ComposerCommands

### External Services
- **AI API**: Google Gemini API
- **Payment Gateway**: VNPay / MoMo / ZaloPay (configurable)
- **Email**: SMTP email service
- **Social Auth**: Google OAuth, GitHub OAuth (via Socialite)

### Browser Extension
- **Manifest Version**: V3
- **Supported Browsers**: Chrome & Chromium-based
- **API Communication**: REST + Token-based authentication

---

## 📋 Features Matrix

### User Features
| Feature | Status | Notes |
|---------|--------|-------|
| User Registration/Login | ✅ Complete | Email verification required |
| Social OAuth | ⏳ In Progress | Google, GitHub support planned |
| Browse Prompts | ✅ Complete | With category & tag filtering |
| Search Prompts | ✅ Complete | Basic keyword search |
| Purchase Subscription | ✅ Complete | Bank transfer payment |
| Download Prompts | ✅ Complete | Rate-limited by subscription tier |
| Save Collections | ✅ Complete | Personal bookmarks |
| Rate & Review | ✅ Complete | Community feedback |
| Follow Creators | ✅ Complete | Creator reputation system |
| Profile Management | ✅ Complete | Avatar, bio, credentials |

### Creator Features
| Feature | Status | Notes |
|---------|--------|-------|
| Create Combo | ✅ Complete | Group related prompts |
| Add Prompts | ✅ Complete | With variable support |
| Submit for Review | ✅ Complete | Admin approval workflow |
| Analytics Dashboard | ⏳ Planned | Views, downloads, earnings |
| Monetization | ✅ Complete | Commission on "pro" combos |
| Edit Published Combos | ⏳ Planned | Version control planned |
| Export/Bulk Upload | ⏳ Planned | CSV import/export |

### Admin Features
| Feature | Status | Notes |
|---------|--------|-------|
| Content Moderation | ✅ Complete | Approve/reject combos |
| User Management | ✅ Complete | Role assignment |
| Payment Processing | ✅ Complete | Bank verification |
| Analytics Dashboard | ⏳ Planned | Platform metrics |
| Plan Management | ✅ Complete | Create/edit subscription plans |
| Notification System | ⏳ In Progress | Email alerts |

### Browser Extension
| Feature | Status | Notes |
|---------|--------|-------|
| Sidebar Popup | ⏳ In Progress | Quick access UI |
| Prompt Search | ✅ Complete | API integration ready |
| Prompt Display | ✅ Complete | Formatted popup view |
| Copy to Clipboard | ✅ Complete | One-click copy |
| Variable Fill | ✅ Complete | Auto-populate fields |
| Token Authentication | ✅ Complete | User-specific tokens |
| Premium Features | ⏳ Planned | AI suggestions, scoring |

---

## 🗂️ Project File Structure Overview

```
promptnhanh/
├── app/
│   ├── Http/Controllers/           # 20+ request handlers
│   ├── Models/                     # 13 Eloquent models
│   ├── Services/                   # 7 service classes
│   ├── Notifications/              # Email notification classes
│   └── Providers/                  # Bootstrap & service configuration
├── routes/
│   ├── web.php                     # Main web + API routes
│   ├── auth.php                    # Authentication routes
│   └── console.php                 # Artisan commands
├── database/
│   ├── migrations/                 # 20 migration files
│   ├── factories/                  # Test data generators
│   └── seeders/                    # Initial data seeding
├── resources/
│   ├── views/                      # Blade templates
│   ├── css/                        # Tailwind configuration
│   └── js/                         # Alpine.js components
├── tests/                          # Feature + Unit tests
├── config/                         # Application configuration
├── storage/                        # Logs, uploads, cache
└── public/                         # Static assets, index.php
```

---

## 🚀 Quick Start Commands

```bash
# Setup
composer run setup

# Development
composer run dev

# Testing
php artisan test

# Code Quality
composer pint

# Database
php artisan migrate:refresh --seed

# Queue Processing
php artisan queue:listen

# Cache Clear
php artisan cache:clear

# Build Frontend
npm run build
```

---

## 📈 Project Roadmap

### Phase 1: MVP Launch (Q2 2026)
- Core marketplace functionality
- Basic browser extension
- Subscription system
- Creator monetization

### Phase 2: Enhancement (Q3-Q4 2026)
- Social features (followers, leaderboard)
- Advanced search & recommendations
- Payment gateway integration
- Admin analytics

### Phase 3: Expansion (2027)
- Mobile applications
- AI-powered personalization
- Community features
- Affiliate program

---

## 🤝 Contributing Guidelines

### Before Contributing
1. Fork the repository
2. Clone locally
3. Follow setup instructions in README_NEW.md
4. Create feature branch from `develop`

### Development Process
1. Write tests first (TDD approach)
2. Implement feature
3. Run: `php artisan test` and `composer pint`
4. Update documentation
5. Commit with clear messages
6. Push and create pull request

### Code Standards
- Follow PSR-12 coding standard
- Write self-documenting code with comments for complex logic
- Keep functions focused and small (DRY principle)
- Add property/method type hints
- Update README if changing public API

### Pull Request Checklist
- [ ] Tests written and passing
- [ ] Code follows PSR-12
- [ ] Documentation updated
- [ ] No hard-coded values or secrets
- [ ] Commit messages are clear
- [ ] All new dependencies explained

---

## 🔐 Security & Privacy

### Data Protection
- User passwords hashed with bcrypt
- Email verification required for key features
- Rate limiting on sensitive endpoints
- CSRF protection on all forms

### API Security
- Bearer token auth for extension API
- CORS restrictions for specific origins
- Input validation on all endpoints
- SQL injection prevention via Eloquent ORM

### Payment Security
- Bank transfer verification (no card data stored)
- Encrypted configuration for API keys
- Server-side validation of all transactions
- Audit logs for financial operations

---

## 📞 Support Resources

### Documentation
- Main README: [README_NEW.md](README_NEW.md)
- Project Plan: [implementation_plan.md](implementation_plan.md)
- Repository Summary: [REPOSITORY_SUMMARY.md](REPOSITORY_SUMMARY.md)
- API Documentation: (In `/docs` folder, if available)

### Community
- GitHub Issues: Bug reports & feature requests
- Discussions: Technical questions & ideas
- Discord: Community chat (planned)

### Troubleshooting
- Check `.env` configuration first
- Verify database migrations ran: `php artisan migrate:status`
- Inspect logs: `storage/logs/laravel.log`
- Use `php artisan tinker` for debugging

---

## 📜 License & Attribution

**License**: MIT License  
**Copyright**: © 2026 PromptNhanh Development Team  

Permission is granted to use, modify, and distribute with proper attribution.

---

## 🎯 Key Performance Indicators (KPIs)

| KPI | Target | Tool |
|-----|--------|------|
| Page Load Time | < 2s | Laravel Debugbar, New Relic |
| API Response Time | < 500ms | Log monitoring |
| Uptime | 99.5% | Heartbeat monitoring |
| Test Coverage | 70%+ | PHPUnit + CodeCov |
| Code Quality | A grade | SonarQube/Scrutinizer |

---

## 🔮 Vision Statement

**PromptNhanh** aims to democratize AI prompt access for Vietnamese users while empowering creators to monetize their expertise. By combining a marketplace, browser integration, and AI-assisted curation, we're building the go-to platform for anyone exploring the potential of AI tools.

---

**Created**: April 16, 2026  
**Last Updated**: April 16, 2026  
**Status**: Documentation Complete (v1.0)
