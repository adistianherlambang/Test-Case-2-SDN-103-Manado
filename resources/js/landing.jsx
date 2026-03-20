import React from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter, Routes, Route } from 'react-router-dom';
import { HelmetProvider } from 'react-helmet-async';

import Navbar from './components/Navbar';
import Footer from './components/Footer';
import Beranda from './pages/Beranda';
import Berita from './pages/Berita';
import BeritaDetail from './pages/BeritaDetail';
import Guru from './pages/Guru';
import Profil from './pages/Profil';
import Pengumuman from './pages/Pengumuman';

import './landing.css';

function App() {
    return (
        <HelmetProvider>
            <BrowserRouter>
                <div className="min-h-screen flex flex-col bg-white">
                    <Navbar />
                    <main className="flex-1">
                        <Routes>
                            <Route path="/" element={<Beranda />} />
                            <Route path="/berita" element={<Berita />} />
                            <Route path="/berita/:slug" element={<BeritaDetail />} />
                            <Route path="/guru" element={<Guru />} />
                            <Route path="/profil" element={<Profil />} />
                            <Route path="/pengumuman" element={<Pengumuman />} />
                        </Routes>
                    </main>
                    <Footer />
                </div>
            </BrowserRouter>
        </HelmetProvider>
    );
}

createRoot(document.getElementById('app')).render(<App />);

