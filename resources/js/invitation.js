export function registerInvitationComponents(Alpine) {
    Alpine.data('invitationExperience', (config) => ({
        opened: Boolean(config.autoOpen),
        isPreview: Boolean(config.isPreview),
        targetTs: new Date(config.eventDateIso).getTime(),
        countdown: { days: '00', hours: '00', minutes: '00', seconds: '00', passed: false },
        rsvpForm: {
            guest_name: config.initialGuestName || '',
            status: config.initialRsvpStatus || 'attending',
            total_guests: config.initialTotalGuests || 1,
            message: '',
        },
        wishForm: {
            sender_name: config.initialGuestName || '',
            message: '',
        },
        submittingRsvp: false,
        submittingWish: false,
        rsvpSavedStatus: config.initialRsvpStatus || null,
        messages: Array.isArray(config.initialMessages) ? config.initialMessages : [],
        rsvpUrl: config.rsvpUrl || '',
        wishUrl: config.wishUrl || '',

        init() {
            this.updateCountdown();
            setInterval(() => this.updateCountdown(), 1000);
        },

        openInvitation() {
            this.opened = true;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        updateCountdown() {
            const diff = this.targetTs - Date.now();
            if (Number.isNaN(diff) || diff <= 0) {
                this.countdown = { days: '00', hours: '00', minutes: '00', seconds: '00', passed: true };
                return;
            }
            const days = Math.floor(diff / 86400000);
            const hours = Math.floor((diff % 86400000) / 3600000);
            const minutes = Math.floor((diff % 3600000) / 60000);
            const seconds = Math.floor((diff % 60000) / 1000);
            this.countdown = {
                days: String(days).padStart(2, '0'),
                hours: String(hours).padStart(2, '0'),
                minutes: String(minutes).padStart(2, '0'),
                seconds: String(seconds).padStart(2, '0'),
                passed: false,
            };
        },

        async submitRsvp() {
            if (this.isPreview) {
                window.Swal.fire({
                    icon: 'info',
                    title: 'Mode Preview Admin',
                    text: 'Konfirmasi RSVP dinonaktifkan pada tampilan preview.',
                    confirmButtonColor: '#641E2B',
                    background: '#FFFDF7',
                    color: '#382820',
                });
                return;
            }

            this.submittingRsvp = true;
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(this.rsvpUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify(this.rsvpForm),
                });

                const data = await res.json();
                if (!res.ok) {
                    const firstError = data?.errors ? Object.values(data.errors).flat()[0] : (data?.message || 'Gagal menyimpan konfirmasi.');
                    throw new Error(firstError);
                }

                this.rsvpSavedStatus = data.rsvp?.status || this.rsvpForm.status;
                if (data.guest_message) {
                    this.messages.unshift(data.guest_message);
                    this.rsvpForm.message = '';
                }

                window.Swal.fire({
                    icon: 'success',
                    title: 'Konfirmasi Tersimpan',
                    text: data.message || 'Terima kasih, konfirmasi kehadiran Anda telah kami catat.',
                    confirmButtonColor: '#641E2B',
                    background: '#FFFDF7',
                    color: '#382820',
                });
            } catch (err) {
                window.Swal.fire({
                    icon: 'error',
                    title: 'Belum Berhasil',
                    text: err.message || 'Terjadi kendala saat mengirim RSVP.',
                    confirmButtonColor: '#641E2B',
                    background: '#FFFDF7',
                    color: '#382820',
                });
            } finally {
                this.submittingRsvp = false;
            }
        },

        async submitWish() {
            if (this.isPreview) {
                window.songketToast('Mode Preview: ucapan tidak disimpan', 'info');
                return;
            }

            this.submittingWish = true;
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(this.wishUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify(this.wishForm),
                });

                const data = await res.json();
                if (!res.ok) {
                    const firstError = data?.errors ? Object.values(data.errors).flat()[0] : (data?.message || 'Gagal mengirim ucapan.');
                    throw new Error(firstError);
                }

                if (data.guest_message) {
                    this.messages.unshift(data.guest_message);
                }
                this.wishForm.message = '';

                window.songketToast(data.message || 'Ucapan & doa berhasil dikirim');
            } catch (err) {
                window.Swal.fire({
                    icon: 'error',
                    title: 'Belum Berhasil',
                    text: err.message || 'Terjadi kendala saat mengirim ucapan.',
                    confirmButtonColor: '#641E2B',
                    background: '#FFFDF7',
                    color: '#382820',
                });
            } finally {
                this.submittingWish = false;
            }
        },
    }));
}
