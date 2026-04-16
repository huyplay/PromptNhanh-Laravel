## Repository Description (for GitHub)

### Short Description (60 characters)

**PromptNhanh** – AI Prompt Marketplace for Vietnamese Users

---

### Full Description (160 characters - for repo metadata)

PromptNhanh is a Laravel-powered AI prompt marketplace with browser extension support. Discover, purchase, and manage high-quality prompts for ChatGPT, Claude, and Gemini.

---

### GitHub Topics (Keywords)
```
ai-prompts
chatgpt
claude
gemini
marketplace
laravel
tailwind-css
browser-extension
vietnamese
prompt-library
mongodb-free
subscription
creator-economy
```

---

### Repository Details

**Type**: Full-Stack Web Application + Browser Extension  
**Status**: In Development (v0.1.0)  
**Release Date Target**: Q2 2026  
**Primary Language**: PHP (Backend) + JavaScript (Frontend)  

---

### Quick Stats

| Metric | Value |
|--------|-------|
| Core Models | 13 Eloquent models |
| API Endpoints | 15+ REST endpoints |
| Authentication Methods | Laravel Breeze + Social OAuth |
| Payment Gateways | VNPay, MoMo, ZaloPay (configurable) |
| AI Integrations | Google Gemini API |
| Browser Support | Chrome/Chromium (Manifest V3) |
| PHP Version | 8.2+ |
| Laravel Version | 11.x |
| Database | MySQL 8.0+ |

---

## Executive Summary

**PromptNhanh** solves the problem of fragmented, low-quality AI prompt discovery by providing a curated marketplace specifically designed for Vietnamese users. Users struggle to find reliable prompts for their work and learning, while creators lack a platform to monetize their expertise. 

The platform bridges this gap through a three-part ecosystem:

1. **Web App**: Browse, filter, and purchase prompts with subscription flexibility
2. **Browser Extension**: One-click access to prompts while using AI tools
3. **Creator Dashboard**: Publish and monetize prompts with AI-assisted quality scoring

Revenue streams include subscription plans, creator commissions, and premium features. The integration with Google Gemini ensures prompt quality and provides AI-powered recommendations and suggestions.

---

## Market Positioning

| Aspect | Detail |
|--------|--------|
| **Target Users** | Gen Z & Millennials in Vietnam (students, professionals, creators) |
| **Primary Use Cases** | Content creation, coding assistance, productivity, learning |
| **Unique Selling Point** | Vietnamese-first design + creator monetization + AI quality assurance |
| **Competitor Analysis** | Different from ChatGPT marketplace (not integrated); offers flexibility and community |
| **Growth Strategy** | Organic community growth, creator incentives, browser extension virality |

---

## Technical Highlights

### Architecture
- **Clean MVC**: Separation of controllers, models, and views
- **Service Layer**: Business logic isolated in dedicated service classes
- **Queue Processing**: Async handling of payments, notifications, batch operations
- **RESTful API**: Dedicated `/api/ext` endpoints for browser extension

### Security
- **Authentication**: Laravel Breeze with email verification
- **Authorization**: Spatie Laravel Permission for role-based access control
- **CORS Handling**: Custom middleware for extension communication
- **Rate Limiting**: Throttle middleware to prevent abuse
- **Validation**: Form Request validation across all endpoints

### Performance
- **Caching**: Redis-backed session and cache storage
- **Database Indexing**: Optimized queries with composite indexes
- **Pagination**: Cursor-based pagination for large datasets
- **Image Optimization**: Server-side compression
- **Frontend**: Vite with development HMR

---

## Deployment Notes

### Local Development
Use `composer run dev` for full-stack development with auto-reload.

### Production Deployment
1. Set `APP_DEBUG=false` in `.env`
2. Run `php artisan config:cache`
3. Set up reverse proxy (nginx/Apache)
4. Configure SSL certificate
5. Set up job queue supervisor for background tasks
6. Use Redis for sessions and cache

### Environment Requirements
- PHP-FPM or similar
- MySQL 8.0+
- Redis server
- Node.js for asset compilation
- Adequate storage for uploaded images/files

---

## Key Features Checklist

### MVP (Current/v0.1)
- [x] User authentication with email verification
- [x] Combo creation and submission workflow
- [x] Subscription plan purchase (bank transfer)
- [x] Admin approval process for combos
- [x] Creator profiles and ratings
- [x] Search and filtering by category/tags
- [x] Browser extension basic functionality
- [x] Download tracking and limits

### v1.0
- [ ] Social OAuth integration
- [ ] Payment gateway integration (VNPay, etc.)
- [ ] Email notification system
- [ ] Leaderboard and rankings
- [ ] Creator analytics dashboard
- [ ] Advanced search with semantic capabilities
- [ ] Collections/bookmarks system
- [ ] Browser extension premium features

### Future Versions
- [ ] Mobile apps (iOS/Android)
- [ ] AI-powered recommendations
- [ ] Affiliate program
- [ ] Online editor with live preview
- [ ] Community forums/discussions
- [ ] Creator collaboration tools

---

## Getting Help

### For Developers
1. Check existing tests in `tests/` directory
2. Review database migrations for schema understanding
3. Examine service classes for business logic patterns
4. Consult implementation_plan.md for project roadmap

### For Contributors
- Set up development environment using "Getting Started" section in README
- Run tests before submitting PR: `php artisan test`
- Follow code style: `composer pint`
- Write clear commit messages

### Common Issues
- **SQLite not found**: Enable pdo_sqlite extension or switch to MySQL
- **Vite HMR not working**: Check firewall and VITE_HOST env var
- **Queue jobs not processing**: Ensure queue worker is running
- **Email not sending**: Verify SMTP credentials in .env

---

## Version History

- **v0.1.0** (Current) - Initial development release with core features
- **v1.0.0** - Planned - Full feature set with payment integration
- **v2.0.0** - Planned - Mobile apps and advanced AI features

---

**Last Updated**: April 16, 2026  
**Maintainer**: PromptNhanh Development Team
