// Contact Form Handler
document.addEventListener('DOMContentLoaded', function() {
    const bookingForm = document.getElementById('bookingForm');
    const formMessage = document.getElementById('formMessage');
    
    if (bookingForm) {
        bookingForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(bookingForm);
            const data = {
                name: formData.get('name'),
                phone: formData.get('phone'),
                email: formData.get('email'),
                device: formData.get('device'),
                issue: formData.get('issue'),
                preferred_date: formData.get('preferred_date') || 'Not specified'
            };
            
            // Disable submit button and show loading
            const submitBtn = bookingForm.querySelector('.btn-submit');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoading = submitBtn.querySelector('.btn-loading');
            
            submitBtn.disabled = true;
            btnText.style.display = 'none';
            btnLoading.style.display = 'flex';
            
            // Hide previous messages
            formMessage.className = 'form-message';
            formMessage.style.display = 'none';
            
            try {
                // Send email using PHP backend
                const response = await fetch('send-email.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (response.ok && result.success) {
                    // Success
                    formMessage.className = 'form-message success';
                    formMessage.textContent = '✓ Thank you! Your appointment request has been received. We\'ll contact you shortly.';
                    formMessage.style.display = 'block';
                    
                    // Reset form
                    bookingForm.reset();
                    
                    // Scroll to message
                    formMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else {
                    throw new Error(result.message || 'Failed to send email');
                }
            } catch (error) {
                console.error('Error:', error);
                
                // Fallback: Create mailto link
                const mailtoLink = `mailto:skyfixla@gmail.com?subject=New Appointment Request from ${encodeURIComponent(data.name)}&body=${encodeURIComponent(`
New Appointment Request

Customer Details:
Name: ${data.name}
Phone: ${data.phone}
Email: ${data.email}

Device Information:
Device Type: ${data.device}
Issue Description: ${data.issue}

Preferred Date: ${data.preferred_date}
                `)}`;
                
                // Show fallback message
                formMessage.className = 'form-message success';
                formMessage.innerHTML = `
                    Thank you for your interest! 
                    <br><br>
                    <strong>Please click the button below to send your appointment request via email:</strong>
                    <br><br>
                    <a href="${mailtoLink}" style="display: inline-block; background: var(--accent-1); color: white; padding: 0.8rem 1.5rem; border-radius: 25px; text-decoration: none; font-weight: 600; margin-top: 0.5rem;">
                        Send Email
                    </a>
                    <br><br>
                    Or call us directly at: <strong><a href="tel:2132217067" style="color: var(--accent-1);">(213) 221-7067</a></strong>
                `;
                formMessage.style.display = 'block';
            } finally {
                // Re-enable submit button
                submitBtn.disabled = false;
                btnText.style.display = 'block';
                btnLoading.style.display = 'none';
            }
        });
        
        // Phone number formatting
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 0) {
                    if (value.length <= 3) {
                        value = `(${value}`;
                    } else if (value.length <= 6) {
                        value = `(${value.slice(0, 3)}) ${value.slice(3)}`;
                    } else {
                        value = `(${value.slice(0, 3)}) ${value.slice(3, 6)}-${value.slice(6, 10)}`;
                    }
                }
                e.target.value = value;
            });
        }
        
        // Form validation feedback
        const inputs = bookingForm.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = '#ef4444';
                } else {
                    this.style.borderColor = '';
                }
            });
            
            input.addEventListener('input', function() {
                if (this.style.borderColor === 'rgb(239, 68, 68)') {
                    this.style.borderColor = '';
                }
            });
        });
    }
});
