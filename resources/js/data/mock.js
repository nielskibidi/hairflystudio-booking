export const services = [
    { id: 'regular', name: 'Regular', description: 'Potong, cuci, hair tonic, styling', price: 60000, duration: 30, badge: 'Rekomendasi' },
    { id: 'exec', name: 'Executive', description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C', price: 110000, duration: 60 },
    {
        id: 'execmsk',
        name: 'Executive Masker',
        description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker',
        price: 150000,
        duration: 75,
    },
    { id: 'shavehead', name: 'Shaving Head', description: 'Foam, shaving, handuk H/C', price: 100000, duration: 30 },
    { id: 'shave', name: 'Shaving', description: 'Foam, shaving, handuk H/C, scrub', price: 60000, duration: 20 },
    {
        id: 'full',
        name: 'Full service',
        description: 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker, masker rambut',
        price: 170000,
        duration: 90,
    },
];

export const barbers = [
    { id: 'any', name: 'Siapa saja', specialty: null, isAnyone: true, offDays: [] },
    { id: 'bima', name: 'Bima', specialty: 'Fade', isAnyone: false, offDays: ['2026-12-11'] },
    { id: 'yoga', name: 'Yoga', specialty: 'Classic', isAnyone: false, offDays: [] },
    { id: 'rian', name: 'Rian', specialty: 'Kids', isAnyone: false, offDays: [] },
    { id: 'doni', name: 'Doni', specialty: 'Undercut', isAnyone: false, offDays: [] },
];

export const timeSlots = [
    { barberId: 'bima', date: '2026-12-11', time: '10.00', available: false },
    { barberId: 'yoga', date: '2026-12-11', time: '10.00', available: true },
    { barberId: 'rian', date: '2026-12-11', time: '10.00', available: true },
    { barberId: 'doni', date: '2026-12-11', time: '10.00', available: true },
    { barberId: 'yoga', date: '2026-12-11', time: '10.30', available: true },
    { barberId: 'rian', date: '2026-12-11', time: '10.30', available: false },
    { barberId: 'doni', date: '2026-12-11', time: '10.30', available: true },
    { barberId: 'yoga', date: '2026-12-11', time: '11.00', available: true },
    { barberId: 'rian', date: '2026-12-11', time: '11.00', available: true },
    { barberId: 'doni', date: '2026-12-11', time: '11.00', available: false },
    { barberId: 'bima', date: '2026-12-12', time: '10.00', available: true },
    { barberId: 'bima', date: '2026-12-12', time: '10.30', available: true },
    { barberId: 'bima', date: '2026-12-12', time: '11.00', available: false },
    { barberId: 'bima', date: '2026-12-12', time: '11.30', available: true },
    { barberId: 'bima', date: '2026-12-12', time: '13.00', available: true },
    { barberId: 'bima', date: '2026-12-12', time: '13.30', available: false },
    { barberId: 'bima', date: '2026-12-12', time: '14.00', available: true },
    { barberId: 'bima', date: '2026-12-12', time: '14.30', available: true },
    { barberId: 'yoga', date: '2026-12-12', time: '10.00', available: true },
    { barberId: 'yoga', date: '2026-12-12', time: '10.30', available: false },
    { barberId: 'yoga', date: '2026-12-12', time: '11.00', available: true },
    { barberId: 'yoga', date: '2026-12-12', time: '11.30', available: true },
    { barberId: 'yoga', date: '2026-12-12', time: '13.00', available: true },
    { barberId: 'yoga', date: '2026-12-12', time: '13.30', available: true },
    { barberId: 'yoga', date: '2026-12-12', time: '14.00', available: false },
    { barberId: 'yoga', date: '2026-12-12', time: '14.30', available: true },
    { barberId: 'rian', date: '2026-12-12', time: '10.00', available: true },
    { barberId: 'rian', date: '2026-12-12', time: '10.30', available: true },
    { barberId: 'rian', date: '2026-12-12', time: '11.00', available: true },
    { barberId: 'rian', date: '2026-12-12', time: '11.30', available: false },
    { barberId: 'rian', date: '2026-12-12', time: '13.00', available: true },
    { barberId: 'rian', date: '2026-12-12', time: '13.30', available: true },
    { barberId: 'rian', date: '2026-12-12', time: '14.00', available: true },
    { barberId: 'rian', date: '2026-12-12', time: '14.30', available: false },
    { barberId: 'doni', date: '2026-12-12', time: '10.00', available: true },
    { barberId: 'doni', date: '2026-12-12', time: '10.30', available: true },
    { barberId: 'doni', date: '2026-12-12', time: '11.00', available: false },
    { barberId: 'doni', date: '2026-12-12', time: '11.30', available: true },
    { barberId: 'doni', date: '2026-12-12', time: '13.00', available: true },
    { barberId: 'doni', date: '2026-12-12', time: '13.30', available: false },
    { barberId: 'doni', date: '2026-12-12', time: '14.00', available: true },
    { barberId: 'doni', date: '2026-12-12', time: '14.30', available: true },
];

export const businessHours = { open: '07.00', close: '22.00' };

export const styleOptions = ['Fade', 'Undercut', 'Klasik', 'Crop', 'Lainnya'];

export const barberInitials = {
    bima: 'B',
    yoga: 'Y',
    rian: 'R',
    doni: 'D',
};
