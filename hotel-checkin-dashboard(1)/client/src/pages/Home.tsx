import { useEffect, useState } from "react";
import { useLocation } from "wouter";
import { toast } from "sonner";
import {
  ArrowLeft,
  ArrowUpRight,
  BedDouble,
  Bell,
  BookOpenCheck,
  CalendarDays,
  Check,
  ChevronDown,
  CircleAlert,
  ClipboardCheck,
  DoorClosed,
  DoorOpen,
  Edit3,
  Eye,
  Hotel,
  KeyRound,
  LayoutDashboard,
  LogOut,
  Mail,
  MapPin,
  Menu,
  MoreHorizontal,
  Phone,
  Plus,
  Search,
  ShieldCheck,
  SlidersHorizontal,
  Trash2,
  UserRound,
  UsersRound,
  X,
} from "lucide-react";

type ModalKind =
  | "addGuest"
  | "editGuest"
  | "guestDetail"
  | "confirmDelete"
  | "addRoom"
  | "editRoom"
  | "roomDetail"
  | "bookingDetail"
  | "confirmCheckIn"
  | "checkInSuccess"
  | "confirmCheckOut"
  | "checkOutSuccess"
  | null;

type NavKey = "dashboard" | "guests" | "rooms" | "bookings" | "payments" | "checkin" | "checkout" | "profile";

const guests = [
  { id: 1, nik: "3273012208900001", name: "Alya Ramadhani", phone: "0812 4512 8091", email: "alya.ramadhani@email.com", address: "Jl. Merdeka No. 48, Bandung", initials: "AR" },
  { id: 2, nik: "3174011208920004", name: "Dimas Pratama", phone: "0813 6648 9122", email: "dimas.pratama@email.com", address: "Jl. Taman Sari No. 22, Jakarta", initials: "DP" },
  { id: 3, nik: "3273020808910002", name: "Nadia Putri", phone: "0851 7250 4451", email: "nadputri@email.com", address: "Jl. Asia Afrika No. 17, Bandung", initials: "NP" },
  { id: 4, nik: "3273051408890008", name: "Reza Mahendra", phone: "0811 9920 2208", email: "reza.mahendra@email.com", address: "Jl. Cihampelas No. 71, Bandung", initials: "RM" },
  { id: 5, nik: "3273030308930009", name: "Salsa Aulia", phone: "0822 1140 3380", email: "salsa.a@email.com", address: "Jl. Pahlawan No. 9, Cimahi", initials: "SA" },
];

const rooms = [
  { id: 1, number: "101", type: "Deluxe King", price: "Rp 850.000", status: "Available" },
  { id: 2, number: "204", type: "Executive Twin", price: "Rp 1.150.000", status: "Occupied" },
  { id: 3, number: "305", type: "Premier Suite", price: "Rp 1.750.000", status: "Available" },
  { id: 4, number: "112", type: "Deluxe Twin", price: "Rp 850.000", status: "Available" },
  { id: 5, number: "218", type: "Executive King", price: "Rp 1.250.000", status: "Occupied" },
  { id: 6, number: "401", type: "Grand Suite", price: "Rp 2.450.000", status: "Available" },
];

const bookings = [
  { id: "BK-2026-0918", guest: "Alya Ramadhani", initials: "AR", room: "204", checkIn: "18 Sep 2026", checkOut: "22 Sep 2026", guests: 2, total: "Rp 4.600.000", status: "Active", receptionist: "Rani Pratiwi" },
  { id: "BK-2026-0919", guest: "Dimas Pratama", initials: "DP", room: "218", checkIn: "19 Sep 2026", checkOut: "23 Sep 2026", guests: 1, total: "Rp 5.000.000", status: "Active", receptionist: "Rani Pratiwi" },
  { id: "BK-2026-0920", guest: "Nadia Putri", initials: "NP", room: "101", checkIn: "25 Sep 2026", checkOut: "27 Sep 2026", guests: 2, total: "Rp 1.700.000", status: "Pending", receptionist: "Fajar Nugraha" },
  { id: "BK-2026-0902", guest: "Reza Mahendra", initials: "RM", room: "112", checkIn: "2 Sep 2026", checkOut: "5 Sep 2026", guests: 3, total: "Rp 2.550.000", status: "Completed", receptionist: "Rani Pratiwi" },
  { id: "BK-2026-0907", guest: "Salsa Aulia", initials: "SA", room: "305", checkIn: "7 Sep 2026", checkOut: "9 Sep 2026", guests: 2, total: "Rp 3.500.000", status: "Cancelled", receptionist: "Fajar Nugraha" },
];

const roomTypes = [
  { id: 1, name: "Deluxe King", capacity: 2, price: "Rp 850.000", rooms: 18 },
  { id: 2, name: "Executive Twin", capacity: 2, price: "Rp 1.150.000", rooms: 12 },
  { id: 3, name: "Premier Suite", capacity: 4, price: "Rp 1.750.000", rooms: 10 },
  { id: 4, name: "Grand Suite", capacity: 4, price: "Rp 2.450.000", rooms: 8 },
];

const payments = [
  { id: "PAY-2026-0401", booking: "BK-2026-0918", guest: "Alya Ramadhani", amount: "Rp 4.600.000", method: "Transfer Bank", date: "22 Sep 2026, 10.16", status: "Paid", cashier: "Rani Pratiwi" },
  { id: "PAY-2026-0400", booking: "BK-2026-0919", guest: "Dimas Pratama", amount: "Rp 5.000.000", method: "Kartu Debit", date: "22 Sep 2026, 09.49", status: "Paid", cashier: "Rani Pratiwi" },
  { id: "PAY-2026-0399", booking: "BK-2026-0920", guest: "Nadia Putri", amount: "Rp 850.000", method: "Tunai", date: "21 Sep 2026, 16.23", status: "Partial", cashier: "Fajar Nugraha" },
  { id: "PAY-2026-0398", booking: "BK-2026-0902", guest: "Reza Mahendra", amount: "Rp 2.550.000", method: "Transfer Bank", date: "5 Sep 2026, 12.08", status: "Refunded", cashier: "Rani Pratiwi" },
];

const navItems: { key: NavKey; label: string; icon: typeof LayoutDashboard }[] = [
  { key: "dashboard", label: "Dashboard", icon: LayoutDashboard },
  { key: "guests", label: "Data Tamu", icon: UsersRound },
  { key: "rooms", label: "Data Kamar", icon: BedDouble },
  { key: "bookings", label: "Booking", icon: BookOpenCheck },
  { key: "payments", label: "Pembayaran", icon: ClipboardCheck },
  { key: "checkin", label: "Check-In", icon: DoorOpen },
  { key: "checkout", label: "Check-Out", icon: DoorClosed },
];

const pageMeta: Record<NavKey, { title: string; subtitle: string }> = {
  dashboard: { title: "Dashboard", subtitle: "Ringkasan operasional hotel hari ini." },
  guests: { title: "Data Tamu", subtitle: "Kelola profil dan informasi tamu hotel." },
  rooms: { title: "Data Kamar", subtitle: "Pantau ketersediaan dan pengaturan kamar." },
  bookings: { title: "Booking", subtitle: "Kelola reservasi dan status menginap tamu." },
  payments: { title: "Pembayaran", subtitle: "Catat transaksi dan status pembayaran booking." },
  checkin: { title: "Check-In", subtitle: "Proses kedatangan tamu dengan cepat dan akurat." },
  checkout: { title: "Check-Out", subtitle: "Selesaikan masa menginap dan perbarui status kamar." },
  profile: { title: "Akun Saya", subtitle: "Kelola detail akun receptionist." },
};

function statusClass(status: string) {
  return status.toLowerCase();
}

function StatusBadge({ status }: { status: string }) {
  return <span className={`badge ${statusClass(status)}`}>{status}</span>;
}

function Brand() {
  return (
    <div className="brand">
      <div className="brand-mark"><Hotel /></div>
      <div>
        <p className="brand-name">Aurelia</p>
        <p className="brand-sub">Hotel Operations</p>
      </div>
    </div>
  );
}

function Login({ onLogin }: { onLogin: () => void }) {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState(false);

  const submit = (event: React.FormEvent) => {
    event.preventDefault();
    if (!email.trim() || !password.trim()) {
      setError(true);
      return;
    }
    setError(false);
    toast.success("Selamat datang kembali, Rani.");
    onLogin();
  };

  return (
    <main className="login-shell">
      <section className="login-panel">
        <Brand />
        <div className="login-form-wrap">
          <p className="eyebrow">Area Staf</p>
          <h1 className="login-title">Sistem Check-In<br />Tamu Hotel</h1>
          <p className="login-copy">Masuk untuk mengelola operasional dan pengalaman menginap setiap tamu.</p>
          <form className="form-stack" onSubmit={submit}>
            {error && <div className="login-error"><CircleAlert /><span>Email/username dan password wajib diisi. Silakan periksa kembali data Anda.</span></div>}
            <div className="field">
              <label htmlFor="login-email">Email atau Username</label>
              <input id="login-email" value={email} onChange={(e) => setEmail(e.target.value)} placeholder="contoh: rani@aureliahotel.com" autoComplete="username" />
            </div>
            <div className="field">
              <div className="password-row"><label htmlFor="login-password">Password</label><button type="button" className="forgot-link" onClick={() => toast.info("Silakan hubungi administrator hotel untuk reset password.")}>Lupa password?</button></div>
              <input id="login-password" type="password" value={password} onChange={(e) => setPassword(e.target.value)} placeholder="Masukkan password" autoComplete="current-password" />
            </div>
            <button className="button button-primary button-wide" type="submit">Login <ArrowUpRight size={16} /></button>
          </form>
        </div>
        <div className="login-foot"><ShieldCheck size={15} /><span>Akses terbatas untuk staf hotel yang berwenang.</span></div>
      </section>
      <aside className="login-visual">
        <img src="/manus-storage/hotel-lobby-login_32b04d8e.jpg" alt="Interior lobby hotel Aurelia" />
        <div className="visual-content">
          <p className="eyebrow" style={{ color: "#d8b574" }}>Aurelia Hotel</p>
          <h2>Every stay begins with a seamless welcome.</h2>
          <p>Ruang kerja yang terfokus untuk menciptakan pengalaman kedatangan yang hangat, cepat, dan rapi.</p>
          <div className="visual-meta"><span className="visual-line" /><span>Hotel Operations · Indonesia</span></div>
        </div>
      </aside>
    </main>
  );
}

function Sidebar({ current, navigate, logout }: { current: NavKey; navigate: (key: NavKey) => void; logout: () => void }) {
  return (
    <aside className="sidebar">
      <Brand />
      <p className="nav-label">Operasional</p>
      <nav className="nav-list" aria-label="Navigasi utama">
        {navItems.map(({ key, label, icon: Icon }) => <button key={key} className={`nav-item ${current === key ? "active" : ""}`} onClick={() => navigate(key)}><Icon /><span>{label}</span></button>)}
      </nav>
      <div className="nav-spacer" />
      <button className={`sidebar-user ${current === "profile" ? "active" : ""}`} onClick={() => navigate("profile")}>
        <span className="avatar">RP</span><span className="user-copy"><strong>Rani Pratiwi</strong><span>Receptionist</span></span>
      </button>
      <button className="nav-item logout-item" onClick={logout}><LogOut /><span>Logout</span></button>
    </aside>
  );
}

function Header({ navigate, current }: { navigate: (key: NavKey) => void; current: NavKey }) {
  return (
    <>
      <div className="mobile-head"><Brand /><button className="icon-button" aria-label="Menu" onClick={() => toast.info("Navigasi tersedia pada tampilan desktop.")}><Menu /></button></div>
      <header className="topbar">
        <div className="topbar-context"><strong>Hotel Aurelia</strong><span> &nbsp; / &nbsp; {pageMeta[current].title}</span></div>
        <div className="topbar-actions">
          <button className="icon-button" aria-label="Notifikasi" onClick={() => toast.info("Tidak ada notifikasi baru.")}><Bell /><span className="notification-dot" /></button>
          <button className="profile-mini" onClick={() => navigate("profile")}><span className="avatar">RP</span><span>Rani Pratiwi</span><ChevronDown size={14} /></button>
        </div>
      </header>
    </>
  );
}

function Dashboard({ navigate }: { navigate: (key: NavKey) => void }) {
  return (
    <>
      <div className="page-heading"><div><h1>Selamat pagi, Rani.</h1><p>Berikut kondisi hotel dan aktivitas yang memerlukan perhatian hari ini.</p></div><span className="date-stamp">Senin, 22 September 2026</span></div>
      <section className="kpi-grid">
        <article className="card kpi-card teal"><div className="kpi-head"><span>Total Tamu</span><span className="kpi-icon"><UsersRound /></span></div><p className="kpi-value">128</p><span className="kpi-caption">+12 tamu bulan ini</span></article>
        <article className="card kpi-card blue"><div className="kpi-head"><span>Kamar Tersedia</span><span className="kpi-icon"><BedDouble /></span></div><p className="kpi-value">24</p><span className="kpi-caption">Dari 48 kamar aktif</span></article>
        <article className="card kpi-card amber"><div className="kpi-head"><span>Kamar Terisi</span><span className="kpi-icon"><KeyRound /></span></div><p className="kpi-value">21</p><span className="kpi-caption">Occupancy 50,0%</span></article>
        <article className="card kpi-card ink"><div className="kpi-head"><span>Booking Aktif</span><span className="kpi-icon"><BookOpenCheck /></span></div><p className="kpi-value">18</p><span className="kpi-caption">3 tiba hari ini</span></article>
      </section>
      <section className="section-grid">
        <div className="stack">
          <article className="card">
            <div className="card-heading"><div><h2>Check-In Terbaru</h2><p>Tamu yang baru dikonfirmasi hari ini.</p></div><button className="text-link" onClick={() => navigate("checkin")}>Lihat proses <ArrowUpRight size={13} /></button></div>
            <div className="table-wrap"><table className="data-table"><thead><tr><th>Tamu</th><th>Kamar</th><th>Waktu Check-In</th><th>Status</th></tr></thead><tbody>
              <tr><td><Person name="Alya Ramadhani" initials="AR" subtitle="2 tamu" /></td><td><strong>204</strong><br /><small>Executive Twin</small></td><td>22 Sep 2026, 10.14</td><td><StatusBadge status="Active" /></td></tr>
              <tr><td><Person name="Dimas Pratama" initials="DP" subtitle="1 tamu" /></td><td><strong>218</strong><br /><small>Executive King</small></td><td>22 Sep 2026, 09.47</td><td><StatusBadge status="Active" /></td></tr>
              <tr><td><Person name="Maya Sari" initials="MS" subtitle="2 tamu" /></td><td><strong>306</strong><br /><small>Premier Suite</small></td><td>22 Sep 2026, 08.32</td><td><StatusBadge status="Active" /></td></tr>
            </tbody></table></div>
          </article>
          <article className="card">
            <div className="card-heading"><div><h2>Check-Out Terbaru</h2><p>Aktivitas selesai dalam 24 jam terakhir.</p></div><button className="text-link" onClick={() => navigate("checkout")}>Lihat proses <ArrowUpRight size={13} /></button></div>
            <div className="table-wrap"><table className="data-table"><thead><tr><th>Tamu</th><th>Kamar</th><th>Waktu Check-Out</th><th>Status</th></tr></thead><tbody>
              <tr><td><Person name="Kevin Wijaya" initials="KW" subtitle="3 malam" /></td><td><strong>115</strong><br /><small>Deluxe King</small></td><td>21 Sep 2026, 12.05</td><td><StatusBadge status="Completed" /></td></tr>
              <tr><td><Person name="Citra Lestari" initials="CL" subtitle="2 malam" /></td><td><strong>327</strong><br /><small>Premier Suite</small></td><td>21 Sep 2026, 11.22</td><td><StatusBadge status="Completed" /></td></tr>
            </tbody></table></div>
          </article>
        </div>
        <aside className="stack">
          <article className="card"><div className="card-heading"><div><h2>Aksi Cepat</h2><p>Pintasan operasional utama.</p></div></div><div className="quick-actions">
            <button className="quick-action" onClick={() => navigate("guests")}><span className="quick-icon"><Plus /></span><span><strong>Tambah Tamu</strong><span>Daftarkan profil tamu baru</span></span></button>
            <button className="quick-action" onClick={() => navigate("checkin")}><span className="quick-icon"><DoorOpen /></span><span><strong>Check-In Tamu</strong><span>Proses kedatangan sekarang</span></span></button>
            <button className="quick-action" onClick={() => navigate("checkout")}><span className="quick-icon"><DoorClosed /></span><span><strong>Check-Out Tamu</strong><span>Selesaikan masa menginap</span></span></button>
          </div></article>
          <article className="card"><div className="card-heading"><div><h2>Status Kamar</h2><p>Ringkasan dari 48 kamar.</p></div></div><div className="room-bars">
            <div className="bar-row"><span>Tersedia</span><div className="bar-track"><div className="bar-fill" style={{ width: "50%" }} /></div><strong>24</strong></div>
            <div className="bar-row"><span>Terisi</span><div className="bar-track"><div className="bar-fill amber" style={{ width: "44%" }} /></div><strong>21</strong></div>
            <div className="bar-row"><span>Perawatan</span><div className="bar-track"><div className="bar-fill ink" style={{ width: "6%" }} /></div><strong>3</strong></div>
          </div></article>
          <article className="card"><div className="card-heading"><div><h2>Pembayaran Terbaru</h2><p>Total masuk hari ini · <strong>Rp 9.600.000</strong></p></div><button className="text-link" onClick={() => navigate("payments")}>Lihat semua <ArrowUpRight size={13} /></button></div><div className="quick-actions" style={{ paddingTop: 12 }}>
            {payments.slice(0, 2).map((payment) => <div className="payment-mini" key={payment.id}><span className="quick-icon"><ClipboardCheck /></span><span><strong>{payment.guest}</strong><span>{payment.method} · {payment.amount}</span></span><StatusBadge status={payment.status} /></div>)}
          </div></article>
        </aside>
      </section>
    </>
  );
}

function Person({ name, initials, subtitle }: { name: string; initials: string; subtitle: string }) {
  return <div className="person-cell"><span className="mini-avatar">{initials}</span><span><strong>{name}</strong><span>{subtitle}</span></span></div>;
}

function GuestsPage({ open }: { open: (kind: ModalKind) => void }) {
  const [query, setQuery] = useState("");
  const filtered = guests.filter((guest) => `${guest.name} ${guest.nik} ${guest.email}`.toLowerCase().includes(query.toLowerCase()));
  return <>
    <PageHeading page="guests" action={<button className="button button-primary" onClick={() => open("addGuest")}><Plus size={16} /> Tambah Tamu</button>} />
    <div className="toolbar"><div className="toolbar-left"><div className="search-wrap"><Search /><input value={query} onChange={(e) => setQuery(e.target.value)} placeholder="Cari nama, NIK, atau email..." /></div><button className="filter-button"><SlidersHorizontal /> Filter</button></div><div className="toolbar-right"><span className="date-stamp">{filtered.length} dari {guests.length} tamu</span></div></div>
    <article className="card"><div className="table-wrap">{filtered.length ? <table className="data-table"><thead><tr><th>No</th><th>NIK</th><th>Nama</th><th>No. Telepon</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr></thead><tbody>{filtered.map((guest, index) => <tr key={guest.id}><td>{String(index + 1).padStart(2, "0")}</td><td>{guest.nik}</td><td><Person name={guest.name} initials={guest.initials} subtitle="Tamu terdaftar" /></td><td>{guest.phone}</td><td>{guest.email}</td><td>{guest.address}</td><td><div className="action-cell"><Action icon={<Eye />} label="Detail tamu" onClick={() => open("guestDetail")} /><Action icon={<Edit3 />} label="Edit tamu" onClick={() => open("editGuest")} /><Action icon={<Trash2 />} label="Hapus tamu" danger onClick={() => open("confirmDelete")} /></div></td></tr>)}</tbody></table> : <EmptyState title="Tamu tidak ditemukan" text="Coba gunakan kata kunci nama, NIK, atau email yang berbeda." />}</div></article>
  </>;
}

function RoomsPage({ open }: { open: (kind: ModalKind) => void }) {
  const [query, setQuery] = useState("");
  const filtered = rooms.filter((room) => `${room.number} ${room.type} ${room.status}`.toLowerCase().includes(query.toLowerCase()));
  return <>
    <PageHeading page="rooms" action={<button className="button button-primary" onClick={() => open("addRoom")}><Plus size={16} /> Tambah Kamar</button>} />
    <div className="toolbar"><div className="toolbar-left"><div className="search-wrap"><Search /><input value={query} onChange={(e) => setQuery(e.target.value)} placeholder="Cari nomor atau tipe kamar..." /></div><button className="filter-button"><SlidersHorizontal /> Semua Status</button></div><div className="toolbar-right"><span className="date-stamp">{filtered.length} kamar ditemukan</span></div></div>
    <article className="card"><div className="table-wrap">{filtered.length ? <table className="data-table"><thead><tr><th>No</th><th>Nomor Kamar</th><th>Tipe Kamar</th><th>Harga / Malam</th><th>Status</th><th>Aksi</th></tr></thead><tbody>{filtered.map((room, index) => <tr key={room.id}><td>{String(index + 1).padStart(2, "0")}</td><td><strong>{room.number}</strong></td><td>{room.type}</td><td>{room.price}</td><td><StatusBadge status={room.status} /></td><td><div className="action-cell"><Action icon={<Eye />} label="Detail kamar" onClick={() => open("roomDetail")} /><Action icon={<Edit3 />} label="Edit kamar" onClick={() => open("editRoom")} /></div></td></tr>)}</tbody></table> : <EmptyState title="Kamar tidak ditemukan" text="Tidak ada kamar yang sesuai dengan pencarian Anda." />}</div></article>
    <div className="room-grid" style={{ marginTop: 18 }}>{rooms.slice(0, 3).map((room) => <article className={`card room-card ${room.status === "Occupied" ? "occupied" : ""}`} key={room.id}><div className="room-number">{room.number}</div><div className="room-type">{room.type}</div><div className="room-price">{room.price} / malam</div><StatusBadge status={room.status} /></article>)}</div>
    <article className="card" style={{ marginTop: 18 }}><div className="card-heading"><div><h2>Master Tipe Kamar</h2><p>Harga dan kapasitas kini dikelola pada tabel room_types.</p></div><button className="button button-secondary" onClick={() => toast.success("Form tipe kamar siap ditambahkan.")}><Plus size={15} /> Tambah Tipe</button></div><div className="table-wrap"><table className="data-table"><thead><tr><th>Nama Tipe</th><th>Kapasitas</th><th>Harga / Malam</th><th>Jumlah Kamar</th><th>Aksi</th></tr></thead><tbody>{roomTypes.map((type) => <tr key={type.id}><td><strong>{type.name}</strong></td><td>{type.capacity} orang</td><td>{type.price}</td><td>{type.rooms} kamar</td><td><div className="action-cell"><Action icon={<Edit3 />} label="Edit tipe kamar" onClick={() => toast.info(`Edit ${type.name}`)} /><Action icon={<MoreHorizontal />} label="Opsi tipe kamar" onClick={() => toast.info(`Opsi ${type.name}`)} /></div></td></tr>)}</tbody></table></div></article>
  </>;
}

function BookingsPage({ open }: { open: (kind: ModalKind) => void }) {
  const [query, setQuery] = useState("");
  const filtered = bookings.filter((booking) => `${booking.id} ${booking.guest} ${booking.room} ${booking.status}`.toLowerCase().includes(query.toLowerCase()));
  return <>
    <PageHeading page="bookings" />
    <div className="toolbar"><div className="toolbar-left"><div className="search-wrap"><Search /><input value={query} onChange={(e) => setQuery(e.target.value)} placeholder="Cari ID booking atau nama tamu..." /></div><button className="filter-button"><SlidersHorizontal /> Semua Status</button><button className="filter-button"><CalendarDays /> Semua Tanggal</button></div><div className="toolbar-right"><span className="date-stamp">{filtered.length} booking ditemukan</span></div></div>
    <article className="card"><div className="table-wrap">{filtered.length ? <table className="data-table"><thead><tr><th>ID Booking</th><th>Nama Tamu</th><th>Kamar</th><th>Check-In</th><th>Check-Out</th><th>Jumlah Tamu</th><th>Total Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>{filtered.map((booking) => <tr key={booking.id}><td><strong>{booking.id}</strong></td><td><Person name={booking.guest} initials={booking.initials} subtitle="Tamu terdaftar" /></td><td>{booking.room}</td><td>{booking.checkIn}</td><td>{booking.checkOut}</td><td>{booking.guests} orang</td><td><strong>{booking.total}</strong></td><td><StatusBadge status={booking.status} /></td><td><div className="action-cell"><Action icon={<Eye />} label="Detail booking" onClick={() => open("bookingDetail")} /></div></td></tr>)}</tbody></table> : <EmptyState title="Booking tidak ditemukan" text="Coba ubah kata kunci atau filter status booking Anda." />}</div></article>
  </>;
}

function PaymentsPage() {
  const [query, setQuery] = useState("");
  const filtered = payments.filter((payment) => `${payment.id} ${payment.booking} ${payment.guest} ${payment.method} ${payment.status}`.toLowerCase().includes(query.toLowerCase()));
  return <>
    <PageHeading page="payments" action={<button className="button button-primary" onClick={() => toast.success("Form pembayaran baru siap digunakan.")}><Plus size={16} /> Catat Pembayaran</button>} />
    <section className="kpi-grid payment-kpis"><article className="card kpi-card teal"><div className="kpi-head"><span>Total Terbayar</span><span className="kpi-icon"><ClipboardCheck /></span></div><p className="kpi-value" style={{ fontSize: 24 }}>Rp 9,6 jt</p><span className="kpi-caption">Hari ini · 2 transaksi</span></article><article className="card kpi-card amber"><div className="kpi-head"><span>Menunggu Pelunasan</span><span className="kpi-icon"><CircleAlert /></span></div><p className="kpi-value">1</p><span className="kpi-caption">Booking perlu ditindaklanjuti</span></article><article className="card kpi-card blue"><div className="kpi-head"><span>Refund</span><span className="kpi-icon"><ArrowLeft /></span></div><p className="kpi-value">1</p><span className="kpi-caption">Transaksi bulan ini</span></article><article className="card kpi-card ink"><div className="kpi-head"><span>Metode Favorit</span><span className="kpi-icon"><MoreHorizontal /></span></div><p className="kpi-value" style={{ fontSize: 24 }}>Transfer</p><span className="kpi-caption">50% dari transaksi</span></article></section>
    <div className="toolbar" style={{ marginTop: 18 }}><div className="toolbar-left"><div className="search-wrap"><Search /><input value={query} onChange={(e) => setQuery(e.target.value)} placeholder="Cari ID pembayaran, booking, atau tamu..." /></div><button className="filter-button"><SlidersHorizontal /> Semua Status</button><button className="filter-button"><CalendarDays /> Periode</button></div><div className="toolbar-right"><span className="date-stamp">{filtered.length} transaksi</span></div></div>
    <article className="card"><div className="table-wrap">{filtered.length ? <table className="data-table"><thead><tr><th>ID Pembayaran</th><th>Booking</th><th>Tamu</th><th>Jumlah</th><th>Metode</th><th>Tanggal</th><th>Status</th><th>Petugas</th><th>Aksi</th></tr></thead><tbody>{filtered.map((payment) => <tr key={payment.id}><td><strong>{payment.id}</strong></td><td>{payment.booking}</td><td>{payment.guest}</td><td><strong>{payment.amount}</strong></td><td>{payment.method}</td><td>{payment.date}</td><td><StatusBadge status={payment.status} /></td><td>{payment.cashier}</td><td><div className="action-cell"><Action icon={<Eye />} label="Detail pembayaran" onClick={() => toast.info(`${payment.id} · ${payment.amount}`)} /><Action icon={<MoreHorizontal />} label="Opsi pembayaran" onClick={() => toast.info("Opsi pembayaran dibuka.")} /></div></td></tr>)}</tbody></table> : <EmptyState title="Pembayaran tidak ditemukan" text="Coba ubah kata kunci atau filter transaksi Anda." />}</div></article>
  </>;
}

function CheckInPage({ open }: { open: (kind: ModalKind) => void }) {
  const [selectedRoom, setSelectedRoom] = useState("101");
  const selected = rooms.find((room) => room.number === selectedRoom) || rooms[0];
  return <>
    <PageHeading page="checkin" />
    <div className="flow-layout"><article className="card flow-card"><div className="stepper"><Step number="1" label="Tamu" complete /><Step number="2" label="Kamar" active /><Step number="3" label="Detail" /><Step number="4" label="Konfirmasi" /></div>
      <section><h2 className="form-section-title"><UserRound /> Pilih Tamu</h2><div className="field full"><label htmlFor="checkin-guest">Tamu</label><select id="checkin-guest" defaultValue="1"><option value="1">Alya Ramadhani · 3273012208900001</option>{guests.slice(1).map((guest) => <option value={guest.id} key={guest.id}>{guest.name} · {guest.nik}</option>)}</select></div></section>
      <section style={{ marginTop: 25 }}><h2 className="form-section-title"><BedDouble /> Pilih Kamar</h2><div className="room-choice-grid">{rooms.slice(0, 4).map((room) => <button className={`room-choice ${selectedRoom === room.number ? "selected" : ""}`} key={room.id} onClick={() => setSelectedRoom(room.number)} disabled={room.status === "Occupied"}><span><strong>Kamar {room.number}</strong><span>{room.type} · {room.price}</span></span><StatusBadge status={room.status} /></button>)}</div><div className="info-callout"><CircleAlert /><span>Kamar <strong>204</strong> sedang terisi sehingga tidak dapat dipilih untuk check-in baru.</span></div></section>
      <section style={{ marginTop: 25 }}><h2 className="form-section-title"><CalendarDays /> Detail Menginap</h2><div className="form-grid"><div className="field"><label htmlFor="checkin-date">Tanggal Check-In</label><input id="checkin-date" type="date" defaultValue="2026-09-22" /></div><div className="field"><label htmlFor="checkout-date">Tanggal Check-Out</label><input id="checkout-date" type="date" defaultValue="2026-09-25" /></div><div className="field full"><label htmlFor="guest-count">Jumlah Tamu</label><select id="guest-count" defaultValue="2"><option value="1">1 orang</option><option value="2">2 orang</option><option value="3">3 orang</option><option value="4">4 orang</option></select></div></div></section>
      <section style={{ marginTop: 25 }}><h2 className="form-section-title"><ClipboardCheck /> Pembayaran Awal</h2><div className="form-grid"><div className="field"><label htmlFor="payment-amount">Jumlah Dibayar</label><input id="payment-amount" defaultValue="850000" inputMode="numeric" /></div><div className="field"><label htmlFor="payment-method">Metode Pembayaran</label><select id="payment-method" defaultValue="transfer"><option value="transfer">Transfer Bank</option><option value="debit">Kartu Debit</option><option value="cash">Tunai</option></select></div></div><div className="info-callout"><CircleAlert /><span>Transaksi akan dicatat sebagai <strong>Partial</strong> jika jumlah pembayaran lebih kecil dari total booking.</span></div></section>
      <div className="form-footer"><button className="button button-secondary" onClick={() => toast.info("Form check-in disimpan sebagai draf.")}>Simpan Draf</button><button className="button button-primary" onClick={() => open("confirmCheckIn")}>Lanjut ke Konfirmasi <ArrowUpRight size={15} /></button></div>
    </article>
    <aside className="stack"><article className="card card-pad"><div className="card-heading" style={{ padding: "0 0 15px" }}><div><h2>Ringkasan Check-In</h2><p>Periksa data sebelum konfirmasi.</p></div></div><div className="summary-list" style={{ paddingTop: 17 }}><Summary label="Nama Tamu" value="Alya Ramadhani" /><Summary label="Kamar" value={`${selected.number} · ${selected.type}`} /><Summary label="Check-In" value="22 Sep 2026" /><Summary label="Check-Out" value="25 Sep 2026" /><Summary label="Jumlah Tamu" value="2 orang" /><Summary label="Harga / Malam" value={selected.price} /></div></article><article className="card card-pad"><h2 className="form-section-title"><ShieldCheck /> Validasi Kamar</h2><div className="info-callout" style={{ marginTop: 0 }}><Check /><span>Kamar <strong>{selected.number}</strong> tersedia dan siap digunakan untuk check-in.</span></div></article></aside></div>
  </>;
}

function Step({ number, label, active, complete }: { number: string; label: string; active?: boolean; complete?: boolean }) {
  return <div className={`step ${active ? "active" : ""} ${complete ? "complete" : ""}`}><span className="step-dot">{complete ? <Check size={12} /> : number}</span><span>{label}</span></div>;
}

function Summary({ label, value }: { label: string; value: string }) {
  return <div className="summary-row"><span>{label}</span><strong>{value}</strong></div>;
}

function CheckOutPage({ open }: { open: (kind: ModalKind) => void }) {
  const [searched, setSearched] = useState(true);
  return <>
    <PageHeading page="checkout" />
    <div className="flow-layout"><article className="card flow-card"><div className="stepper"><Step number="1" label="Cari Booking" complete /><Step number="2" label="Review" active /><Step number="3" label="Konfirmasi" /></div>
      <h2 className="form-section-title"><Search /> Cari Booking Aktif</h2><div className="toolbar" style={{ marginBottom: 0 }}><div className="toolbar-left" style={{ width: "100%" }}><div className="search-wrap" style={{ flex: 1 }}><Search /><input defaultValue="Alya Ramadhani" placeholder="Cari nama tamu atau ID booking..." /></div><button className="button button-secondary" onClick={() => setSearched(true)}>Cari</button></div></div>
      {searched ? <><div className="checkout-result"><span className="avatar warm">AR</span><span><strong>Alya Ramadhani</strong><span>BK-2026-0918 · Kamar 204 · Executive Twin</span></span><StatusBadge status="Active" /></div><section style={{ marginTop: 23 }}><h2 className="form-section-title"><ClipboardCheck /> Detail Menginap</h2><div className="summary-list"><Summary label="Tanggal Check-In" value="18 Sep 2026 · 10.14" /><Summary label="Rencana Check-Out" value="22 Sep 2026 · Hari ini" /><Summary label="Durasi Menginap" value="4 malam" /><Summary label="Jumlah Tamu" value="2 orang" /><Summary label="Status Kamar" value="Occupied" /></div></section><div className="info-callout"><CircleAlert /><span>Setelah checkout dikonfirmasi, status booking akan menjadi <strong>Completed</strong> dan Kamar 204 akan tersedia.</span></div><div className="form-footer"><button className="button button-secondary" onClick={() => setSearched(false)}>Ganti Booking</button><button className="button button-primary" onClick={() => open("confirmCheckOut")}>Konfirmasi Check-Out <ArrowUpRight size={15} /></button></div></> : <EmptyState title="Pilih booking aktif" text="Gunakan pencarian di atas untuk menemukan tamu yang akan check-out." />}
    </article><aside className="stack"><article className="card card-pad"><div className="card-heading" style={{ padding: "0 0 15px" }}><div><h2>Yang Perlu Diperiksa</h2><p>Pastikan sebelum checkout.</p></div></div><div className="summary-list" style={{ paddingTop: 17 }}><Summary label="Data tamu" value="Sesuai" /><Summary label="Kunci kamar" value="Telah diterima" /><Summary label="Status booking" value="Active" /></div></article><article className="card card-pad"><h2 className="form-section-title"><DoorOpen /> Dampak Check-Out</h2><div className="info-callout" style={{ marginTop: 0 }}><Check /><span>Kamar akan segera berstatus <strong>Available</strong> untuk proses check-in berikutnya.</span></div></article></aside></div>
  </>;
}

function ProfilePage({ logout }: { logout: () => void }) {
  return <>
    <PageHeading page="profile" />
    <div className="profile-layout"><article className="card profile-card"><div className="profile-avatar">RP</div><h2>Rani Pratiwi</h2><p>rani.pratiwi@aureliahotel.com</p><span className="role-pill">Receptionist</span><button className="button button-primary button-wide" style={{ marginTop: 23 }} onClick={() => toast.success("Mode edit profil siap digunakan.")}><Edit3 size={15} /> Edit Profile</button><button className="button button-secondary button-wide" style={{ marginTop: 10 }} onClick={logout}><LogOut size={15} /> Logout</button></article><div className="stack"><article className="card profile-details"><div className="detail-row"><span className="detail-icon"><UserRound /></span><span><span>Nama Lengkap</span><strong>Rani Pratiwi</strong></span></div><div className="detail-row"><span className="detail-icon"><Mail /></span><span><span>Email</span><strong>rani.pratiwi@aureliahotel.com</strong></span></div><div className="detail-row"><span className="detail-icon"><ShieldCheck /></span><span><span>Role Aktif</span><strong>Receptionist</strong></span></div><div className="detail-row"><span className="detail-icon"><Hotel /></span><span><span>Unit Kerja</span><strong>Front Office · Hotel Aurelia</strong></span></div></article><article className="card card-pad"><div className="card-heading" style={{ padding: "0 0 15px" }}><div><h2>Hak Akses dari user_roles</h2><p>Role dapat ditambah tanpa mengubah data pengguna.</p></div><button className="text-link" onClick={() => toast.info("Pengaturan role hanya untuk Admin.")}>Kelola role</button></div><div className="access-list"><div><span className="role-pill">Receptionist</span><small>Check-in, check-out, tamu, booking</small></div><div><span className="role-pill muted">Cashier</span><small>Catat pembayaran dan lihat riwayat transaksi</small></div></div></article></div></div>
  </>;
}

function PageHeading({ page, action }: { page: NavKey; action?: React.ReactNode }) {
  const meta = pageMeta[page];
  return <div className="page-heading"><div><h1>{meta.title}</h1><p>{meta.subtitle}</p></div>{action}</div>;
}

function Action({ icon, label, danger, onClick }: { icon: React.ReactNode; label: string; danger?: boolean; onClick: () => void }) {
  return <button className={`table-action ${danger ? "danger" : ""}`} aria-label={label} title={label} onClick={onClick}>{icon}</button>;
}

function EmptyState({ title, text }: { title: string; text: string }) {
  return <div className="empty-state"><div><span className="empty-icon"><Search /></span><h3>{title}</h3><p>{text}</p></div></div>;
}

function Modal({ kind, close, navigate }: { kind: ModalKind; close: () => void; navigate: (key: NavKey) => void }) {
  if (!kind) return null;
  const isSuccess = kind === "checkInSuccess" || kind === "checkOutSuccess";
  const isConfirm = kind === "confirmCheckIn" || kind === "confirmCheckOut" || kind === "confirmDelete";
  const titleMap: Record<Exclude<ModalKind, null>, string> = {
    addGuest: "Tambah Tamu", editGuest: "Edit Data Tamu", guestDetail: "Detail Tamu", confirmDelete: "Hapus Data Tamu", addRoom: "Tambah Kamar", editRoom: "Edit Data Kamar", roomDetail: "Detail Kamar", bookingDetail: "Detail Booking", confirmCheckIn: "Konfirmasi Check-In", checkInSuccess: "Check-In Berhasil", confirmCheckOut: "Konfirmasi Check-Out", checkOutSuccess: "Check-Out Berhasil",
  };
  const submitForm = () => { close(); toast.success(kind === "addRoom" || kind === "editRoom" ? "Data kamar berhasil disimpan." : "Data tamu berhasil disimpan."); };
  const confirm = () => {
    if (kind === "confirmDelete") { close(); toast.success("Data tamu berhasil dihapus."); return; }
    if (kind === "confirmCheckIn") { close(); setTimeout(() => window.dispatchEvent(new CustomEvent("hotel-modal", { detail: "checkInSuccess" })), 50); return; }
    if (kind === "confirmCheckOut") { close(); setTimeout(() => window.dispatchEvent(new CustomEvent("hotel-modal", { detail: "checkOutSuccess" })), 50); }
  };
  const onSuccessClose = () => { close(); navigate(kind === "checkInSuccess" ? "dashboard" : "rooms"); };
  return <div className="modal-backdrop" role="presentation" onMouseDown={(event) => { if (event.target === event.currentTarget) close(); }}><div className="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title"><div className="modal-head"><div><h2 id="modal-title">{titleMap[kind]}</h2>{!isSuccess && !isConfirm && <p>Lengkapi informasi di bawah untuk menyimpan perubahan.</p>}</div><button className="modal-close" onClick={close} aria-label="Tutup"><X /></button></div>
    {isSuccess ? <><div className="modal-body"><div className="success-panel"><span className="success-symbol"><Check /></span><h3>{kind === "checkInSuccess" ? "Check-In berhasil diproses" : "Check-Out berhasil diproses"}</h3><p>{kind === "checkInSuccess" ? "Booking untuk Alya Ramadhani telah aktif dan status Kamar 101 telah diperbarui menjadi Occupied." : "Booking untuk Alya Ramadhani telah diselesaikan dan status Kamar 204 telah diperbarui menjadi Available."}</p></div></div><div className="modal-actions"><button className="button button-primary" onClick={onSuccessClose}>Selesai</button></div></> : isConfirm ? <><div className="modal-body"><div className="warning-box"><CircleAlert /><span>{kind === "confirmDelete" ? "Data tamu yang dihapus tidak dapat dikembalikan. Pastikan tidak ada booking aktif sebelum melanjutkan." : kind === "confirmCheckIn" ? "Pastikan data tamu, kamar, dan tanggal menginap sudah sesuai. Kamar 101 akan berubah menjadi Occupied." : "Pastikan kunci kamar telah diterima. Booking akan menjadi Completed dan Kamar 204 kembali Available."}</span></div></div><div className="modal-actions"><button className="button button-secondary" onClick={close}>Batal</button><button className={`button ${kind === "confirmDelete" ? "button-danger" : "button-primary"}`} onClick={confirm}>{kind === "confirmDelete" ? "Ya, Hapus" : kind === "confirmCheckIn" ? "Konfirmasi Check-In" : "Konfirmasi Check-Out"}</button></div></> : <><div className="modal-body">{kind === "guestDetail" ? <GuestDetail /> : kind === "roomDetail" ? <RoomDetail /> : kind === "bookingDetail" ? <BookingDetail /> : <EntityForm kind={kind} />}</div><div className="modal-actions"><button className="button button-secondary" onClick={close}>Batal</button><button className="button button-primary" onClick={submitForm}>Simpan Data</button></div></>}
  </div></div>;
}

function EntityForm({ kind }: { kind: ModalKind }) {
  const room = kind === "addRoom" || kind === "editRoom";
  return <div className="form-grid">{room ? <><div className="field"><label>Nomor Kamar</label><input defaultValue={kind === "editRoom" ? "101" : ""} placeholder="Contoh: 402" /></div><div className="field"><label>Tipe Kamar</label><select defaultValue={kind === "editRoom" ? "deluxe" : ""}><option value="" disabled>Pilih tipe kamar</option><option value="deluxe">Deluxe King</option><option value="executive">Executive Twin</option><option value="suite">Premier Suite</option></select></div><div className="field"><label>Harga / Malam</label><input defaultValue={kind === "editRoom" ? "850000" : ""} placeholder="Contoh: 850000" inputMode="numeric" /></div><div className="field"><label>Status</label><select defaultValue="available"><option value="available">Available</option><option value="occupied">Occupied</option></select></div></> : <><div className="field full"><label>NIK</label><input defaultValue={kind === "editGuest" ? guests[0].nik : ""} placeholder="Masukkan NIK" /></div><div className="field"><label>Nama Lengkap</label><input defaultValue={kind === "editGuest" ? guests[0].name : ""} placeholder="Nama sesuai identitas" /></div><div className="field"><label>No. Telepon</label><input defaultValue={kind === "editGuest" ? guests[0].phone : ""} placeholder="08xx xxxx xxxx" /></div><div className="field full"><label>Email</label><input defaultValue={kind === "editGuest" ? guests[0].email : ""} placeholder="email@contoh.com" type="email" /></div><div className="field full"><label>Alamat</label><input defaultValue={kind === "editGuest" ? guests[0].address : ""} placeholder="Alamat lengkap tamu" /></div></>}</div>;
}

function GuestDetail() { return <div className="summary-list"><Summary label="NIK" value={guests[0].nik} /><Summary label="Nama" value={guests[0].name} /><Summary label="Telepon" value={guests[0].phone} /><Summary label="Email" value={guests[0].email} /><Summary label="Alamat" value={guests[0].address} /><Summary label="Riwayat Booking" value="3 booking" /></div>; }
function RoomDetail() { return <div className="summary-list"><Summary label="Nomor Kamar" value="101" /><Summary label="Tipe" value="Deluxe King" /><Summary label="Harga" value="Rp 850.000 / malam" /><Summary label="Status" value="Available" /><Summary label="Riwayat Booking" value="14 booking" /></div>; }
function BookingDetail() { return <div className="summary-list"><Summary label="Kode Booking" value="BK-2026-0918" /><Summary label="Tamu" value="Alya Ramadhani" /><Summary label="Kamar" value="204 · Executive Twin" /><Summary label="Check-In" value="18 Sep 2026" /><Summary label="Check-Out" value="22 Sep 2026" /><Summary label="Jumlah Tamu" value="2 orang" /><Summary label="Total Harga" value="Rp 4.600.000" /><Summary label="Receptionist" value="Rani Pratiwi" /><Summary label="Status Pembayaran" value="Paid" /><Summary label="Status Booking" value="Active" /></div>; }

export default function Home() {
  const [location, setLocation] = useLocation();
  const [modal, setModal] = useState<ModalKind>(null);
  const isLogin = location === "/" || location === "/login";
  const pageFromPath = location.replace("/", "") as NavKey;
  const current: NavKey = pageMeta[pageFromPath] ? pageFromPath : "dashboard";
  const navigate = (key: NavKey) => setLocation(`/${key}`);
  const logout = () => { setLocation("/"); toast.info("Anda telah keluar dari sistem."); };
  const open = (kind: ModalKind) => setModal(kind);

  useEffect(() => {
    const listener = (event: Event) => setModal((event as CustomEvent<ModalKind>).detail);
    window.addEventListener("hotel-modal", listener);
    return () => window.removeEventListener("hotel-modal", listener);
  }, []);

  if (isLogin) return <Login onLogin={() => setLocation("/dashboard")} />;
  return <div className="app-shell"><Sidebar current={current} navigate={navigate} logout={logout} /><main className="main-zone"><Header navigate={navigate} current={current} /><section className="content">{current === "dashboard" && <Dashboard navigate={navigate} />}{current === "guests" && <GuestsPage open={open} />}{current === "rooms" && <RoomsPage open={open} />}{current === "bookings" && <BookingsPage open={open} />}{current === "payments" && <PaymentsPage />}{current === "checkin" && <CheckInPage open={open} />}{current === "checkout" && <CheckOutPage open={open} />}{current === "profile" && <ProfilePage logout={logout} />}</section></main><Modal kind={modal} close={() => setModal(null)} navigate={navigate} /></div>;
}
