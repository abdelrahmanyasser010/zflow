// Tiny bridge between scattered "Book a Consultation" CTAs and the booking
// modal (mounted once in AppLayout). Any CTA dispatches the event; the modal
// owns the dialog, state and focus management.
export const openBooking = (service = null) => window.dispatchEvent(new CustomEvent('zflow:book', { detail: { service } }));
