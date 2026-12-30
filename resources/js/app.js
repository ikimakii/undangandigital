import './bootstrap';
import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import { registerInvitationComponents } from './invitation';

window.Alpine = Alpine;
window.Swal = Swal;

registerInvitationComponents(Alpine);

window.songketToast = (title, icon = 'success') => {
    return Swal.fire({
        toast: true,
        position: 'top-end',
        icon,
        title,
        showConfirmButton: false,
        timer: 2800,
        timerProgressBar: true,
        background: '#FFFDF7',
        color: '#382820',
        iconColor: icon === 'error' ? '#991B1B' : '#641E2B',
    });
};

window.songketConfirm = ({ title, text, confirmText = 'Ya, Lanjutkan' }) => {
    return Swal.fire({
        title,
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#641E2B',
        cancelButtonColor: '#78716C',
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal',
        background: '#FFFDF7',
        color: '#382820',
    });
};

Alpine.start();
