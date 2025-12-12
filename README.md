# SKYFIX Repairs Website

Modern, responsive website for SKYFIX device repair shop in Downtown Los Angeles.

## 🎨 Features

- **Split Hero Design**: Eye-catching split screen showing broken vs. fixed devices
- **Booking System**: Contact form with PHP email backend
- **Service Showcase**: Detailed pages for all repair services
- **Customer Reviews**: 5-star rated testimonials
- **Mobile Responsive**: Perfect on all screen sizes
- **Modern UI**: Dark theme with blue accent colors

## 🎯 Pages

- **Home** (`index.html`) - Split hero, services overview, gallery, reviews
- **Services** (`services.html`) - Detailed service descriptions for all device types
- **Reviews** (`reviews.html`) - Customer testimonials and ratings
- **Contact** (`contact.html`) - Booking form and contact information

## 🎨 Color Palette

```css
--bg-primary: #040404   /* Nearly Black Background */
--fg-primary: #FFFFFF   /* White Text */
--accent-1: #4ba5f1     /* Bright Blue */
--accent-2: #82b6de     /* Lighter Blue */
--accent-3: #BEBEBE     /* Light Gray */
```

## 📧 Email Configuration

The booking form (`send-email.php`) sends appointment requests to:
- **Email**: skyfixla@gmail.com

### Setup Email Functionality

The website includes a PHP backend for form submissions. To enable email functionality:

1. **Option 1: Use PHP Built-in Mail**
   - Ensure your server has PHP mail() function configured
   - The `send-email.php` file is ready to use

2. **Option 2: Use Web Hosting**
   - Upload files to a web host with PHP support
   - Email will work automatically

3. **Option 3: Local Testing**
   - Form will show a fallback mailto: link for local testing
   - Or configure a local mail server (sendmail, postfix, etc.)

## 🚀 Quick Start

### Local Development

```bash
# Navigate to project directory
cd /home/user/webapp

# Start Python HTTP server
python3 -m http.server 8000

# Or use PHP built-in server (for form functionality)
php -S localhost:8000
```

Then open: `http://localhost:8000`

### Production Deployment

1. **Upload to Web Host**
   - Upload all files to your web hosting service
   - Ensure PHP is enabled
   - Email functionality will work automatically

2. **Update Domain**
   - Point your domain (skyfix.tech) to your hosting

3. **SSL Certificate**
   - Enable HTTPS for security (Let's Encrypt is free)

## 📁 File Structure

```
/home/user/webapp/
├── index.html              # Homepage
├── contact.html           # Contact/Booking page
├── services.html          # Services detail page
├── reviews.html           # Customer reviews page
├── send-email.php         # Email backend
├── css/
│   ├── style.css          # Main styles
│   ├── contact.css        # Contact page styles
│   ├── services.css       # Services page styles
│   └── reviews.css        # Reviews page styles
└── js/
    ├── main.js            # Main JavaScript
    └── contact.js         # Form handling
```

## 📍 Business Information

**SKYFIX Repairs - Downtown LA**
- **Address**: 240 S Broadway, Los Angeles, CA 90012
- **Phone**: (213) 221-7067
- **Email**: skyfixla@gmail.com
- **Website**: skyfix.tech

**Hours:**
- Monday - Friday: 9AM - 6PM
- Saturday: 10AM - 6PM
- Sunday: Closed

## 🔗 Social Media

- Facebook: https://www.facebook.com/profile.php?id=61552971218326
- Instagram: https://www.instagram.com/skyfix__repairs/
- X (Twitter): https://x.com/SkyfixLA
- Yelp: https://www.yelp.com/biz/skyfix-repairs-los-angeles-3

## 🛠️ Technologies Used

- **HTML5**: Semantic markup
- **CSS3**: Modern styling with Flexbox & Grid
- **JavaScript**: Interactive features
- **PHP**: Email backend
- **Google Fonts**: Inter font family
- **SVG Icons**: Scalable vector graphics

## 📱 Responsive Breakpoints

- Desktop: 1200px+
- Tablet: 768px - 1199px
- Mobile: < 768px

## 🔧 Customization

### Update Colors
Edit `css/style.css` and change the CSS variables in `:root`:

```css
:root {
    --bg-primary: #040404;
    --fg-primary: #FFFFFF;
    --accent-1: #4ba5f1;
    --accent-2: #82b6de;
    --accent-3: #BEBEBE;
}
```

### Update Content
- Business info: Edit HTML files directly
- Images: Replace URLs in HTML files
- Services: Modify `services.html`
- Reviews: Update `reviews.html`

## 📊 Performance

- Lightweight CSS (no frameworks)
- Optimized images from hub
- Minimal JavaScript
- Fast page load times

## 🔒 Security

- Form validation (client & server side)
- Sanitized inputs in PHP
- No pricing displayed (as requested)
- HTTPS recommended for production

## 💡 Tips

1. **Test Form Locally**: Use `php -S localhost:8000` instead of Python server to test email functionality
2. **Mobile Testing**: Use browser dev tools to test responsive design
3. **Image Optimization**: All images are already optimized from hub
4. **SEO**: Meta descriptions included in all pages

## 📝 To-Do / Future Enhancements

- [ ] Add online booking calendar integration (Calendly)
- [ ] Add live chat widget
- [ ] Add blog section for repair tips
- [ ] Add warranty information page
- [ ] Add pricing estimator tool
- [ ] Implement multi-language support (Spanish)

## 🆘 Support

For issues or questions:
- Email: skyfixla@gmail.com
- Phone: (213) 221-7067

## 📄 License

© 2024 SKYFIX Repairs. All rights reserved.

---

**Built with ❤️ for SKYFIX Repairs**
