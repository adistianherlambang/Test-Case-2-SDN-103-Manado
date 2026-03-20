import React, { useState } from 'react';
import { Link, useLocation } from 'react-router-dom';

const links = [
    { to: '/', label: 'Beranda' },
    { to: '/profil', label: 'Profil' },
    { to: '/berita', label: 'Berita' },
    { to: '/pengumuman', label: 'Pengumuman' },
    { to: '/guru', label: 'Daftar Guru' },
];

export default function Navbar() {
    const location = useLocation();
    const [isOpen, setIsOpen] = useState(false);

    return (
        <nav className="navbar">
            <div className="navbar-brand">
                <Link to="/" style={{ textDecoration: 'none' }}>
                    <div style={{ display: 'flex', alignItems: 'center', gap: '0.75rem' }}>
                        <div className="navbar-logo">🏫</div>
                        <div>
                            <div className="navbar-title">SDN 103 Manado</div>
                            <div className="navbar-subtitle">Sekolah Dasar Negeri</div>
                        </div>
                    </div>
                </Link>
            </div>
            <div className={`navbar-menu ${isOpen ? 'active' : ''}`}>
                <div className="navbar-links">
                    {links.map(l => (
                        <Link
                            key={l.to}
                            to={l.to}
                            onClick={() => setIsOpen(false)}
                            className={`nav-link${location.pathname === l.to ? ' active' : ''}`}
                        >
                            {l.label}
                        </Link>
                    ))}
                </div>
                <a href="/dashboard" className="nav-btn">Masuk Dashboard</a>
            </div>
            <button className="navbar-toggle" onClick={() => setIsOpen(!isOpen)} aria-label="Toggle menu">
                {isOpen ? '✕' : '☰'}
            </button>
        </nav>
    );
}
