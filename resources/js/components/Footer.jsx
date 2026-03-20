import React from 'react';
import { Link } from 'react-router-dom';

export default function Footer() {
    return (
        <footer className="footer">
            <div className="footer-inner">
                <div>
                    <div className="footer-brand-name">🏫 SDN 103 Manado</div>
                    <p style={{ fontSize: '0.875rem', lineHeight: '1.6', marginTop: '0.5rem' }}>
                        Mewujudkan peserta didik yang beriman, berprestasi, berkarakter, dan berwawasan lingkungan.
                    </p>
                    <div style={{ marginTop: '1rem', fontSize: '0.85rem', display: 'flex', flexDirection: 'column', gap: '0.25rem' }}>
                        <span>📍 Jl. Contoh No. 1, Manado, Sulawesi Utara</span>
                        <span>📞 (0431) 000-000</span>
                        <span>✉️ info@sdn103manado.sch.id</span>
                    </div>
                </div>
                <div>
                    <h4>Navigasi</h4>
                    <ul>
                        {[['/', 'Beranda'], ['/profil', 'Profil Sekolah'], ['/berita', 'Berita'], ['/pengumuman', 'Pengumuman'], ['/guru', 'Daftar Guru']].map(([to, label]) => (
                            <li key={to}><Link to={to}>{label}</Link></li>
                        ))}
                    </ul>
                </div>
                <div>
                    <h4>Akses</h4>
                    <ul>
                        <li><a href="/login">Login Dashboard</a></li>
                        <li><a href="/api/v1/berita">API Berita</a></li>
                    </ul>
                </div>
            </div>
            <div className="footer-bottom">
                <span>© {new Date().getFullYear()} SDN 103 Manado. Hak Cipta Dilindungi.</span>
                <span>Dibangun dengan ❤️ untuk pendidikan</span>
            </div>
        </footer>
    );
}
