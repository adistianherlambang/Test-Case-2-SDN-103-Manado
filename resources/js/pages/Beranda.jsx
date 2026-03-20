import React, { useEffect, useState } from 'react';
import { Helmet } from 'react-helmet-async';
import { Link } from 'react-router-dom';
import axios from 'axios';

function HeroSection() {
    return (
        <section className="hero">
            <div className="hero-content">
                <div className="hero-badge">🏆 Sekolah Dasar Negeri Terbaik di Manado</div>
                <h1>Selamat Datang di<br/>SDN 103 Manado</h1>
                <p>Mewujudkan peserta didik yang beriman, berprestasi, berkarakter, dan berwawasan lingkungan.</p>
                <div className="hero-btns">
                    <Link to="/profil" className="btn-primary">Profil Sekolah</Link>
                    <Link to="/berita" className="btn-outline">Baca Berita</Link>
                </div>
            </div>
        </section>
    );
}

function StatsSection() {
    return (
        <div className="stats-bar">
            <div className="stats-inner">
                {[
                    ['500+', 'Siswa Aktif'],
                    ['30+', 'Tenaga Pengajar'],
                    ['18', 'Kelas Belajar'],
                    ['25+', 'Tahun Berpengalaman'],
                ].map(([val, lbl]) => (
                    <div key={lbl}>
                        <div className="stat-val">{val}</div>
                        <div className="stat-lbl">{lbl}</div>
                    </div>
                ))}
            </div>
        </div>
    );
}

export default function Beranda() {
    const [berita, setBerita] = useState([]);
    const [pengumuman, setPengumuman] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        Promise.all([
            axios.get('/api/v1/berita?per_page=3'),
            axios.get('/api/v1/pengumuman?per_page=4'),
        ]).then(([b, p]) => {
            setBerita(b.data.data || []);
            setPengumuman(p.data.data || []);
        }).finally(() => setLoading(false));
    }, []);

    return (
        <>
            <Helmet>
                <title>SDN 103 Manado - Beranda</title>
                <meta name="description" content="Halaman resmi SDN 103 Manado. Informasi sekolah, berita, kalender akademik, dan lebih banyak lagi." />
            </Helmet>

            <HeroSection />
            <StatsSection />

            {/* Berita Terbaru */}
            <section className="section">
                <div className="section-header">
                    <h2 className="section-title">Berita Terbaru</h2>
                    <p className="section-sub">Informasi dan kegiatan terkini dari SDN 103 Manado</p>
                </div>
                {loading ? (
                    <div className="loading">⏳ Memuat berita...</div>
                ) : berita.length > 0 ? (
                    <div className="grid-3">
                        {berita.map(b => (
                            <div key={b.id} className="card">
                                <div className="card-img">📰</div>
                                <div className="card-body">
                                    <div className="card-date">
                                        {b.published_at ? new Date(b.published_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' }) : ''}
                                    </div>
                                    <Link to={`/berita/${b.slug}`} className="card-title">{b.judul}</Link>
                                    <p className="card-excerpt">{b.konten?.replace(/<[^>]*>/g, '').slice(0, 100)}...</p>
                                </div>
                            </div>
                        ))}
                    </div>
                ) : (
                    <div className="empty">Belum ada berita.</div>
                )}
                <div style={{ textAlign: 'center', marginTop: '2rem' }}>
                    <Link to="/berita" style={{ color: '#1e40af', fontWeight: 600, fontSize: '0.9rem', textDecoration: 'none' }}>
                        Lihat Semua Berita →
                    </Link>
                </div>
            </section>

            {/* Pengumuman */}
            {!loading && pengumuman.length > 0 && (
                <section style={{ background: '#f8fafc', padding: '4rem 0' }}>
                    <div className="section" style={{ paddingTop: 0, paddingBottom: 0 }}>
                        <div className="section-header">
                            <h2 className="section-title">Pengumuman</h2>
                            <p className="section-sub">Informasi penting untuk seluruh warga sekolah</p>
                        </div>
                        <div style={{ maxWidth: '700px', margin: '0 auto' }}>
                            {pengumuman.map(p => (
                                <div key={p.id} className="peng-item">
                                    <p className="peng-title">{p.judul}</p>
                                    <p className="peng-excerpt">{p.konten?.replace(/<[^>]*>/g, '').slice(0, 120)}...</p>
                                    <p className="peng-date">{p.created_at ? new Date(p.created_at).toLocaleDateString('id-ID') : ''}</p>
                                </div>
                            ))}
                        </div>
                        <div style={{ textAlign: 'center', marginTop: '2rem' }}>
                            <Link to="/pengumuman" style={{ color: '#1e40af', fontWeight: 600, fontSize: '0.9rem', textDecoration: 'none' }}>
                                Lihat Semua Pengumuman →
                            </Link>
                        </div>
                    </div>
                </section>
            )}
        </>
    );
}
