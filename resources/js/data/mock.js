function localDateISO(offset = 0) {
    const d = new Date();
    d.setDate(d.getDate() + offset);
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

export function todayISO() {
    return localDateISO(0);
}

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
    { id: 'bima', name: 'Bima', specialty: 'Fade', isAnyone: false, offDays: [localDateISO(0)] },
    { id: 'yoga', name: 'Yoga', specialty: 'Classic', isAnyone: false, offDays: [] },
    { id: 'rian', name: 'Rian', specialty: 'Kids', isAnyone: false, offDays: [] },
    { id: 'doni', name: 'Doni', specialty: 'Undercut', isAnyone: false, offDays: [] },
];

const barberIds = ['bima', 'yoga', 'rian', 'doni'];
const times = ['10.00', '10.30', '11.00', '11.30', '13.00', '13.30', '14.00', '14.30'];

export const timeSlots = [];
for (let i = 0; i < 7; i++) {
    const date = localDateISO(i);
    for (const barberId of barberIds) {
        if (barberId === 'bima' && i === 0) continue;
        for (let t = 0; t < times.length; t++) {
            timeSlots.push({
                barberId,
                date,
                time: times[t],
                available: t % 3 !== 2,
            });
        }
    }
}

export const businessHours = {
    open: '07.00',
    close: '22.00',
    exceptions: [
        { day: 'Jumat', open: '13.00', close: '22.00' },
        { day: 'Sabtu', open: '07.00', close: '18.00' },
    ],
};

export function formatPhone(digits) {
    const groups = [];
    for (let i = 0; i < digits.length; i += 4) {
        groups.push(digits.slice(i, i + 4));
    }
    return groups.join(' ');
}

export const barberInitials = {
    bima: 'B',
    yoga: 'Y',
    rian: 'R',
    doni: 'D',
};
