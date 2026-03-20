import React, { useEffect, useState } from 'react';
import { Helmet } from 'react-helmet-async';
import axios from 'axios';

export default function Profil() {
    const [profil, setProfil] = useState(null);
    const [kalender, setKalender] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        Promise.all([
            axios.get('/api/v1/profil-sekolah'),
            axios.get('/api/v1/kalender'),
        ]).then(([p, k]) => {
            setProfil(p.data);
            setKalender(k.data);
        }).finally(() => setLoading(false));
    }, []);

    if (loading) return <div className="loading" style={{ padding: '8rem' }}>⏳ Memuat...</div>;

    return (
        <>
            <Helmet>
                <title>Profil Sekolah | SDN 103 Manado</title>
                <meta name="description" content={profil?.visi} />
            </Helmet>

            <section style={{ background: 'linear-gradient(135deg, #1e40af, #0ea5e9)', padding: '3rem 2rem', textAlign: 'center', color: 'white' }}>
                <h1 style={{ margin: '0 0 0.5rem', fontSize: '2rem', fontWeight: 800 }}>Profil Sekolah</h1>
                <p style={{ margin: 0, opacity: 0.85 }}>{profil?.nama}</p>
            </section>

            <div className="section">
                <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '2rem' }}>
                    {/* Info Sekolah */}
                    <div style={{ background: 'white', borderRadius: '16px', padding: '2rem', boxShadow: '0 1px 3px rgba(0,0,0,0.07)' }}>
                        <h2 style={{ fontSize: '1.25rem', fontWeight: 700, marginBottom: '1.25rem', color: '#0f172a' }}>🏫 Informasi Sekolah</h2>
                        <div style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem', fontSize: '0.9rem', color: '#374151' }}>
                            <div>📍 <strong>Alamat:</strong> {profil?.alamat}</div>
                            <div>📞 <strong>Telepon:</strong> {profil?.telepon}</div>
                            <div>✉️ <strong>Email:</strong> {profil?.email}</div>
                        </div>
                    </div>

                    {/* Visi */}
                    <div style={{ background: 'white', borderRadius: '16px', padding: '2rem', boxShadow: '0 1px 3px rgba(0,0,0,0.07)' }}>
                        <h2 style={{ fontSize: '1.25rem', fontWeight: 700, marginBottom: '1rem', color: '#0f172a' }}>🎯 Visi</h2>
                        <p style={{ color: '#374151', lineHeight: '1.7', fontSize: '0.9rem', fontStyle: 'italic' }}>
                            "{profil?.visi}"
                        </p>
                    </div>
                </div>

                {/* Misi */}
                {profil?.misi && (
                    <div style={{ background: 'white', borderRadius: '16px', padding: '2rem', boxShadow: '0 1px 3px rgba(0,0,0,0.07)', marginTop: '1.5rem' }}>
                        <h2 style={{ fontSize: '1.25rem', fontWeight: 700, marginBottom: '1.25rem', color: '#0f172a' }}>🚀 Misi</h2>
                        <div style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
                            {profil.misi.map((m, i) => (
                                <div key={i} style={{ display: 'flex', gap: '0.75rem', alignItems: 'flex-start', fontSize: '0.9rem', color: '#374151' }}>
                                    <span style={{ background: '#1e40af', color: 'white', borderRadius: '50%', minWidth: '24px', height: '24px', display: 'flex', alignItems: 'center', justifyContent: 'center', fontSize: '0.75rem', fontWeight: 700 }}>{i+1}</span>
                                    {m}
                                </div>
                            ))}
                        </div>
                    </div>
                )}

                {/* Kalender Akademik */}
                {kalender.length > 0 && (
                    <div style={{ background: 'white', borderRadius: '16px', padding: '2rem', boxShadow: '0 1px 3px rgba(0,0,0,0.07)', marginTop: '1.5rem' }}>
                        <h2 style={{ fontSize: '1.25rem', fontWeight: 700, marginBottom: '1.25rem', color: '#0f172a' }}>📅 Kalender Akademik</h2>
                        <div style={{ display: 'flex', flexDirection: 'column', gap: '0.75rem' }}>
                            {kalender.map(k => (
                                <div key={k.id} style={{ display: 'flex', gap: '1rem', alignItems: 'center', padding: '0.75rem', background: '#f8fafc', borderRadius: '10px', fontSize: '0.875rem' }}>
                                    <div style={{ color: '#1e40af', fontWeight: 600, minWidth: '130px' }}>
                                        {new Date(k.tanggal_mulai).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })}
                                        {k.tanggal_mulai !== k.tanggal_selesai && ` – ${new Date(k.tanggal_selesai).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })}`}
                                    </div>
                                    <div style={{ color: '#374151', fontWeight: 500 }}>{k.nama_kegiatan}</div>
                                </div>
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </>
    );
}
