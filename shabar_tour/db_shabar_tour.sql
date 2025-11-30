--
-- PostgreSQL database dump
--

\restrict P3gd9ceZVi2wsaXPXww0tR1B3AJ2gtiW62iYa6BfrRhVdjjceUhxA2DQDfa0sRL

-- Dumped from database version 14.19 (Homebrew)
-- Dumped by pg_dump version 14.19 (Homebrew)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: akomodasi; Type: TABLE; Schema: public; Owner: muhammad
--

CREATE TABLE public.akomodasi (
    akomodasiid integer NOT NULL,
    paketid integer,
    namaakomodasi character varying(100),
    jenisakomodasi character varying(50),
    alamat text,
    tipekamar character varying(50),
    fasilitas text
);


ALTER TABLE public.akomodasi OWNER TO muhammad;

--
-- Name: akomodasi_akomodasiid_seq; Type: SEQUENCE; Schema: public; Owner: muhammad
--

CREATE SEQUENCE public.akomodasi_akomodasiid_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.akomodasi_akomodasiid_seq OWNER TO muhammad;

--
-- Name: akomodasi_akomodasiid_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: muhammad
--

ALTER SEQUENCE public.akomodasi_akomodasiid_seq OWNED BY public.akomodasi.akomodasiid;


--
-- Name: jamaah; Type: TABLE; Schema: public; Owner: muhammad
--

CREATE TABLE public.jamaah (
    jamaahid integer NOT NULL,
    namalengkap character varying(100) NOT NULL,
    noktp character(16) NOT NULL,
    tgllahir date,
    jeniskelamin character(1),
    alamat text,
    nohp character varying(16),
    CONSTRAINT jamaah_jeniskelamin_check CHECK ((jeniskelamin = ANY (ARRAY['L'::bpchar, 'P'::bpchar])))
);


ALTER TABLE public.jamaah OWNER TO muhammad;

--
-- Name: jamaah_jamaahid_seq; Type: SEQUENCE; Schema: public; Owner: muhammad
--

CREATE SEQUENCE public.jamaah_jamaahid_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.jamaah_jamaahid_seq OWNER TO muhammad;

--
-- Name: jamaah_jamaahid_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: muhammad
--

ALTER SEQUENCE public.jamaah_jamaahid_seq OWNED BY public.jamaah.jamaahid;


--
-- Name: paketperjalanan; Type: TABLE; Schema: public; Owner: muhammad
--

CREATE TABLE public.paketperjalanan (
    paketid integer NOT NULL,
    namapaket character varying(100) NOT NULL,
    deskripsi text,
    harga numeric(12,2),
    durasi integer,
    tanggalberangkat date,
    tanggalpulang date,
    kuota integer,
    slottersedia integer
);


ALTER TABLE public.paketperjalanan OWNER TO muhammad;

--
-- Name: paketperjalanan_paketid_seq; Type: SEQUENCE; Schema: public; Owner: muhammad
--

CREATE SEQUENCE public.paketperjalanan_paketid_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.paketperjalanan_paketid_seq OWNER TO muhammad;

--
-- Name: paketperjalanan_paketid_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: muhammad
--

ALTER SEQUENCE public.paketperjalanan_paketid_seq OWNED BY public.paketperjalanan.paketid;


--
-- Name: pembayaran; Type: TABLE; Schema: public; Owner: muhammad
--

CREATE TABLE public.pembayaran (
    pembayaranid integer NOT NULL,
    jamaahid integer,
    paketid integer,
    tglbayar date,
    jumlahbayar numeric(12,2),
    metodebayar character varying(30),
    statusbayar character varying(30)
);


ALTER TABLE public.pembayaran OWNER TO muhammad;

--
-- Name: pembayaran_pembayaranid_seq; Type: SEQUENCE; Schema: public; Owner: muhammad
--

CREATE SEQUENCE public.pembayaran_pembayaranid_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.pembayaran_pembayaranid_seq OWNER TO muhammad;

--
-- Name: pembayaran_pembayaranid_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: muhammad
--

ALTER SEQUENCE public.pembayaran_pembayaranid_seq OWNED BY public.pembayaran.pembayaranid;


--
-- Name: pendaftaran; Type: TABLE; Schema: public; Owner: muhammad
--

CREATE TABLE public.pendaftaran (
    pendaftaranid integer NOT NULL,
    jamaahid integer,
    paketid integer,
    tgldaftar date,
    statuspendaftaran character varying(30)
);


ALTER TABLE public.pendaftaran OWNER TO muhammad;

--
-- Name: pendaftaran_pendaftaranid_seq; Type: SEQUENCE; Schema: public; Owner: muhammad
--

CREATE SEQUENCE public.pendaftaran_pendaftaranid_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.pendaftaran_pendaftaranid_seq OWNER TO muhammad;

--
-- Name: pendaftaran_pendaftaranid_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: muhammad
--

ALTER SEQUENCE public.pendaftaran_pendaftaranid_seq OWNED BY public.pendaftaran.pendaftaranid;


--
-- Name: pengurusanvisa; Type: TABLE; Schema: public; Owner: muhammad
--

CREATE TABLE public.pengurusanvisa (
    visaid integer NOT NULL,
    jamaahid integer,
    staffid integer,
    tipevisa character varying(50),
    tglpengajuan date,
    tgldisetujui date,
    statusvisa character varying(30)
);


ALTER TABLE public.pengurusanvisa OWNER TO muhammad;

--
-- Name: pengurusanvisa_visaid_seq; Type: SEQUENCE; Schema: public; Owner: muhammad
--

CREATE SEQUENCE public.pengurusanvisa_visaid_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.pengurusanvisa_visaid_seq OWNER TO muhammad;

--
-- Name: pengurusanvisa_visaid_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: muhammad
--

ALTER SEQUENCE public.pengurusanvisa_visaid_seq OWNED BY public.pengurusanvisa.visaid;


--
-- Name: promosi; Type: TABLE; Schema: public; Owner: muhammad
--

CREATE TABLE public.promosi (
    promosiid integer NOT NULL,
    paketid integer,
    judulpromo character varying(100),
    deskripsipromo text,
    tglmulai date,
    tglselesai date,
    media character varying(100)
);


ALTER TABLE public.promosi OWNER TO muhammad;

--
-- Name: promosi_promosiid_seq; Type: SEQUENCE; Schema: public; Owner: muhammad
--

CREATE SEQUENCE public.promosi_promosiid_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.promosi_promosiid_seq OWNER TO muhammad;

--
-- Name: promosi_promosiid_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: muhammad
--

ALTER SEQUENCE public.promosi_promosiid_seq OWNED BY public.promosi.promosiid;


--
-- Name: staff; Type: TABLE; Schema: public; Owner: muhammad
--

CREATE TABLE public.staff (
    staffid integer NOT NULL,
    namastaff character varying(100) NOT NULL,
    jabatan character varying(50),
    kontak character varying(50),
    email character varying(100),
    username character varying(50) NOT NULL,
    password character varying(50) NOT NULL
);


ALTER TABLE public.staff OWNER TO muhammad;

--
-- Name: staff_staffid_seq; Type: SEQUENCE; Schema: public; Owner: muhammad
--

CREATE SEQUENCE public.staff_staffid_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_staffid_seq OWNER TO muhammad;

--
-- Name: staff_staffid_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: muhammad
--

ALTER SEQUENCE public.staff_staffid_seq OWNED BY public.staff.staffid;


--
-- Name: transportasi; Type: TABLE; Schema: public; Owner: muhammad
--

CREATE TABLE public.transportasi (
    transportasiid integer NOT NULL,
    paketid integer,
    jenistransportasi character varying(50),
    namapenyedia character varying(100),
    kelas character varying(50),
    jadwalberangkat date,
    jadwalpulang date
);


ALTER TABLE public.transportasi OWNER TO muhammad;

--
-- Name: transportasi_transportasiid_seq; Type: SEQUENCE; Schema: public; Owner: muhammad
--

CREATE SEQUENCE public.transportasi_transportasiid_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.transportasi_transportasiid_seq OWNER TO muhammad;

--
-- Name: transportasi_transportasiid_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: muhammad
--

ALTER SEQUENCE public.transportasi_transportasiid_seq OWNED BY public.transportasi.transportasiid;


--
-- Name: akomodasi akomodasiid; Type: DEFAULT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.akomodasi ALTER COLUMN akomodasiid SET DEFAULT nextval('public.akomodasi_akomodasiid_seq'::regclass);


--
-- Name: jamaah jamaahid; Type: DEFAULT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.jamaah ALTER COLUMN jamaahid SET DEFAULT nextval('public.jamaah_jamaahid_seq'::regclass);


--
-- Name: paketperjalanan paketid; Type: DEFAULT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.paketperjalanan ALTER COLUMN paketid SET DEFAULT nextval('public.paketperjalanan_paketid_seq'::regclass);


--
-- Name: pembayaran pembayaranid; Type: DEFAULT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pembayaran ALTER COLUMN pembayaranid SET DEFAULT nextval('public.pembayaran_pembayaranid_seq'::regclass);


--
-- Name: pendaftaran pendaftaranid; Type: DEFAULT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pendaftaran ALTER COLUMN pendaftaranid SET DEFAULT nextval('public.pendaftaran_pendaftaranid_seq'::regclass);


--
-- Name: pengurusanvisa visaid; Type: DEFAULT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pengurusanvisa ALTER COLUMN visaid SET DEFAULT nextval('public.pengurusanvisa_visaid_seq'::regclass);


--
-- Name: promosi promosiid; Type: DEFAULT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.promosi ALTER COLUMN promosiid SET DEFAULT nextval('public.promosi_promosiid_seq'::regclass);


--
-- Name: staff staffid; Type: DEFAULT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.staff ALTER COLUMN staffid SET DEFAULT nextval('public.staff_staffid_seq'::regclass);


--
-- Name: transportasi transportasiid; Type: DEFAULT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.transportasi ALTER COLUMN transportasiid SET DEFAULT nextval('public.transportasi_transportasiid_seq'::regclass);


--
-- Data for Name: akomodasi; Type: TABLE DATA; Schema: public; Owner: muhammad
--

COPY public.akomodasi (akomodasiid, paketid, namaakomodasi, jenisakomodasi, alamat, tipekamar, fasilitas) FROM stdin;
1	1	Hotel Makkah Asri	Hotel	Jl. Makkah No. 10	Standard	AC, Wifi, Sarapan
2	2	Hotel Madinah Indah	Hotel	Jl. Madinah No. 15	VIP	AC, Wifi, Sarapan, Kolam Renang
3	3	Hotel Mekah Damai	Hotel	Jl. Mekah No. 20	Standard	AC, Wifi
4	4	Hotel Madinah Suci	Hotel	Jl. Madinah No. 25	VIP	AC, Wifi, Sarapan
5	5	Hotel Religi	Hotel	Jl. Religi No. 5	Standard	AC, Wifi
6	6	Hotel Turki Palace	Hotel	Jl. Turki No. 18	VIP	AC, Wifi, Sarapan, Spa
7	7	Hotel Anak Muda	Hotel	Jl. Muda No. 12	Standard	AC, Wifi
8	8	Hotel Haji Plus	Hotel	Jl. Haji No. 30	VIP	AC, Wifi, Sarapan
9	9	Hotel Halal Asia	Hotel	Jl. Asia No. 22	Standard	AC, Wifi
10	10	Hotel Extended	Hotel	Jl. Extended No. 17	Standard	AC, Wifi, Sarapan
\.


--
-- Data for Name: jamaah; Type: TABLE DATA; Schema: public; Owner: muhammad
--

COPY public.jamaah (jamaahid, namalengkap, noktp, tgllahir, jeniskelamin, alamat, nohp) FROM stdin;
62001	Ahmad Fauzi	3171234567890001	1985-02-15	L	Jl. Merpati No. 12	081111111111
62002	Siti Aminah	3171234567890002	1990-06-22	P	Jl. Kenari No. 8	082222222222
62003	Andi Pratama	3171234567890003	1988-12-05	L	Jl. Melati No. 5	083333333333
62004	Dewi Sartika	3171234567890004	1992-11-11	P	Jl. Rajawali No. 2	084444444444
62005	Rizal Maulana	3171234567890005	1987-08-20	L	Jl. Cendrawasih No. 10	085555555555
62006	Lina Marlina	3171234567890006	1995-04-18	P	Jl. Anggrek No. 7	086666666666
62007	Joko Susanto	3171234567890007	1991-09-09	L	Jl. Kenanga No. 9	087777777777
62008	Ratna Sari	3171234567890008	1989-03-13	P	Jl. Dahlia No. 3	088888888888
62009	Bambang Setiawan	3171234567890009	1986-07-29	L	Jl. Flamboyan No. 4	089999999999
62010	Nina Kusuma	3171234567890010	1993-10-30	P	Jl. Teratai No. 1	080000000000
\.


--
-- Data for Name: paketperjalanan; Type: TABLE DATA; Schema: public; Owner: muhammad
--

COPY public.paketperjalanan (paketid, namapaket, deskripsi, harga, durasi, tanggalberangkat, tanggalpulang, kuota, slottersedia) FROM stdin;
1	Umroh Ekonomi	Paket umroh dengan fasilitas standar	15000000.00	14	2025-01-05	2025-01-19	50	50
2	Umroh VIP	Paket umroh dengan fasilitas VIP	35000000.00	14	2025-02-10	2025-02-24	20	20
3	Haji Reguler	Paket haji reguler	80000000.00	40	2025-06-20	2025-07-30	100	100
4	Haji VIP	Paket haji VIP	150000000.00	40	2025-06-15	2025-07-25	30	30
5	Wisata Religi	Paket wisata religi ke berbagai tempat	10000000.00	7	2025-03-15	2025-03-22	40	40
6	Umroh Plus Turki	Umroh plus wisata Turki	25000000.00	18	2025-04-10	2025-04-28	25	25
7	Umroh Anak Muda	Paket umroh untuk anak muda dengan harga terjangkau	12000000.00	14	2025-05-05	2025-05-19	60	60
8	Haji Plus	Paket haji plus dengan fasilitas lebih	120000000.00	40	2025-06-25	2025-08-04	40	40
9	Wisata Halal Asia	Wisata halal ke negara Asia	15000000.00	10	2025-07-10	2025-07-20	35	35
10	Umroh Ekonomi Extended	Paket umroh ekonomi dengan durasi lebih lama	18000000.00	20	2025-08-01	2025-08-21	45	45
\.


--
-- Data for Name: pembayaran; Type: TABLE DATA; Schema: public; Owner: muhammad
--

COPY public.pembayaran (pembayaranid, jamaahid, paketid, tglbayar, jumlahbayar, metodebayar, statusbayar) FROM stdin;
1	62001	1	2024-12-15	15000000.00	Transfer	Lunas
2	62002	2	2025-01-10	35000000.00	Cash	Lunas
3	62003	3	2025-05-25	80000000.00	Transfer	Lunas
4	62004	1	2025-02-20	15000000.00	Transfer	Lunas
5	62005	4	2025-06-15	150000000.00	Cash	Lunas
6	62006	6	2025-03-20	25000000.00	Transfer	Lunas
7	62007	7	2025-04-10	12000000.00	Cash	Lunas
8	62008	8	2025-05-30	120000000.00	Transfer	Lunas
9	62009	9	2025-06-25	15000000.00	Cash	Lunas
10	62010	10	2025-07-05	18000000.00	Transfer	Lunas
\.


--
-- Data for Name: pendaftaran; Type: TABLE DATA; Schema: public; Owner: muhammad
--

COPY public.pendaftaran (pendaftaranid, jamaahid, paketid, tgldaftar, statuspendaftaran) FROM stdin;
1	62001	1	2024-11-30	Diterima
2	62002	2	2024-12-20	Diterima
3	62003	3	2025-05-05	Diterima
4	62004	1	2025-01-15	Diterima
5	62005	4	2025-06-01	Diterima
6	62006	6	2025-02-25	Diterima
7	62007	7	2025-03-30	Diterima
8	62008	8	2025-05-15	Diterima
9	62009	3	2025-06-10	Diterima
10	62010	10	2025-07-01	Diterima
\.


--
-- Data for Name: pengurusanvisa; Type: TABLE DATA; Schema: public; Owner: muhammad
--

COPY public.pengurusanvisa (visaid, jamaahid, staffid, tipevisa, tglpengajuan, tgldisetujui, statusvisa) FROM stdin;
11	62001	574001	Umroh	2024-12-01	2024-12-10	Disetujui
12	62002	574001	Umroh	2025-01-01	2025-01-05	Disetujui
13	62003	574002	Haji	2025-05-10	2025-05-20	Disetujui
14	62004	574002	Umroh	2025-02-15	2025-02-25	Disetujui
15	62005	574008	Haji	2025-06-01	2025-06-10	Disetujui
16	62006	574004	Umroh	2025-03-10	2025-03-15	Disetujui
17	62007	574004	Umroh	2025-04-05	2025-04-12	Disetujui
18	62008	574004	Haji	2025-05-20	2025-05-28	Disetujui
19	62009	574005	Umroh	2025-06-15	2025-06-22	Disetujui
20	62010	574001	Haji	2025-07-01	2025-07-08	Disetujui
\.


--
-- Data for Name: promosi; Type: TABLE DATA; Schema: public; Owner: muhammad
--

COPY public.promosi (promosiid, paketid, judulpromo, deskripsipromo, tglmulai, tglselesai, media) FROM stdin;
1	1	Diskon Awal Tahun	Diskon 10% untuk paket Umroh Ekonomi	2024-12-01	2025-01-31	banner1.jpg
2	2	Promo VIP	Diskon 5% paket Umroh VIP	2024-12-15	2025-02-15	banner2.jpg
3	3	Haji Reguler Promo	Potongan harga untuk haji reguler	2025-05-01	2025-06-01	banner3.jpg
4	4	Haji VIP Promo	Promo khusus untuk paket haji VIP	2025-05-15	2025-06-15	banner4.jpg
5	5	Wisata Religi Promo	Diskon khusus wisata religi	2025-03-01	2025-03-31	banner5.jpg
6	6	Umroh Plus Turki Promo	Potongan harga 7%	2025-04-01	2025-04-30	banner6.jpg
7	7	Umroh Anak Muda Promo	Harga khusus untuk anak muda	2025-05-01	2025-05-31	banner7.jpg
8	8	Haji Plus Promo	Diskon paket haji plus	2025-06-10	2025-07-10	banner8.jpg
9	9	Wisata Halal Asia Promo	Promo wisata halal Asia	2025-07-01	2025-07-31	banner9.jpg
10	10	Umroh Ekonomi Extended Promo	Diskon tambahan untuk paket extended	2025-08-01	2025-08-31	banner10.jpg
\.


--
-- Data for Name: staff; Type: TABLE DATA; Schema: public; Owner: muhammad
--

COPY public.staff (staffid, namastaff, jabatan, kontak, email, username, password) FROM stdin;
574001	Budi Santoso	Manager	081234567890	budi@mail.com	budi123	passbudi
574002	Sari Dewi	Supervisor	081234567891	sari@mail.com	sari123	passsari
574003	Joko Widodo	Staff	081234567892	joko@mail.com	joko123	passjoko
574004	Ani Ratna	Staff	081234567893	ani@mail.com	ani123	passani
574005	Rudi Hartono	Staff	081234567894	rudi@mail.com	rudi123	passrudi
574006	Dewi Lestari	Manager	081234567895	dewi@mail.com	dewi123	passdewi
574007	Agus Salim	Supervisor	081234567896	agus@mail.com	agus123	passagus
574008	Wati Susanti	Staff	081234567897	wati@mail.com	wati123	passwati
574009	Eko Prasetyo	Staff	081234567898	eko@mail.com	eko123	passeko
574010	Lina Marlina	Staff	081234567899	lina@mail.com	lina123	passlina
\.


--
-- Data for Name: transportasi; Type: TABLE DATA; Schema: public; Owner: muhammad
--

COPY public.transportasi (transportasiid, paketid, jenistransportasi, namapenyedia, kelas, jadwalberangkat, jadwalpulang) FROM stdin;
1	1	Pesawat	Garuda Indonesia	Ekonomi	2025-01-05	2025-01-19
2	2	Pesawat	Saudia Airlines	Bisnis	2025-02-10	2025-02-24
3	3	Pesawat	Emirates	Ekonomi	2025-06-20	2025-07-30
4	4	Pesawat	Qatar Airways	Bisnis	2025-06-15	2025-07-25
5	5	Pesawat	Etihad Airways	Ekonomi	2025-03-15	2025-03-22
6	6	Pesawat	Turkish Airlines	Ekonomi	2025-04-10	2025-04-28
7	7	Pesawat	Lion Air	Ekonomi	2025-05-05	2025-05-19
8	8	Pesawat	Garuda Indonesia	Bisnis	2025-06-25	2025-08-04
9	9	Pesawat	AirAsia	Ekonomi	2025-07-10	2025-07-20
10	10	Pesawat	Citilink	Ekonomi	2025-08-01	2025-08-21
\.


--
-- Name: akomodasi_akomodasiid_seq; Type: SEQUENCE SET; Schema: public; Owner: muhammad
--

SELECT pg_catalog.setval('public.akomodasi_akomodasiid_seq', 10, true);


--
-- Name: jamaah_jamaahid_seq; Type: SEQUENCE SET; Schema: public; Owner: muhammad
--

SELECT pg_catalog.setval('public.jamaah_jamaahid_seq', 62010, true);


--
-- Name: paketperjalanan_paketid_seq; Type: SEQUENCE SET; Schema: public; Owner: muhammad
--

SELECT pg_catalog.setval('public.paketperjalanan_paketid_seq', 10, true);


--
-- Name: pembayaran_pembayaranid_seq; Type: SEQUENCE SET; Schema: public; Owner: muhammad
--

SELECT pg_catalog.setval('public.pembayaran_pembayaranid_seq', 10, true);


--
-- Name: pendaftaran_pendaftaranid_seq; Type: SEQUENCE SET; Schema: public; Owner: muhammad
--

SELECT pg_catalog.setval('public.pendaftaran_pendaftaranid_seq', 10, true);


--
-- Name: pengurusanvisa_visaid_seq; Type: SEQUENCE SET; Schema: public; Owner: muhammad
--

SELECT pg_catalog.setval('public.pengurusanvisa_visaid_seq', 20, true);


--
-- Name: promosi_promosiid_seq; Type: SEQUENCE SET; Schema: public; Owner: muhammad
--

SELECT pg_catalog.setval('public.promosi_promosiid_seq', 10, true);


--
-- Name: staff_staffid_seq; Type: SEQUENCE SET; Schema: public; Owner: muhammad
--

SELECT pg_catalog.setval('public.staff_staffid_seq', 574010, true);


--
-- Name: transportasi_transportasiid_seq; Type: SEQUENCE SET; Schema: public; Owner: muhammad
--

SELECT pg_catalog.setval('public.transportasi_transportasiid_seq', 10, true);


--
-- Name: akomodasi akomodasi_pkey; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.akomodasi
    ADD CONSTRAINT akomodasi_pkey PRIMARY KEY (akomodasiid);


--
-- Name: jamaah jamaah_noktp_key; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.jamaah
    ADD CONSTRAINT jamaah_noktp_key UNIQUE (noktp);


--
-- Name: jamaah jamaah_pkey; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.jamaah
    ADD CONSTRAINT jamaah_pkey PRIMARY KEY (jamaahid);


--
-- Name: paketperjalanan paketperjalanan_pkey; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.paketperjalanan
    ADD CONSTRAINT paketperjalanan_pkey PRIMARY KEY (paketid);


--
-- Name: pembayaran pembayaran_pkey; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_pkey PRIMARY KEY (pembayaranid);


--
-- Name: pendaftaran pendaftaran_pkey; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pendaftaran
    ADD CONSTRAINT pendaftaran_pkey PRIMARY KEY (pendaftaranid);


--
-- Name: pengurusanvisa pengurusanvisa_pkey; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pengurusanvisa
    ADD CONSTRAINT pengurusanvisa_pkey PRIMARY KEY (visaid);


--
-- Name: promosi promosi_pkey; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.promosi
    ADD CONSTRAINT promosi_pkey PRIMARY KEY (promosiid);


--
-- Name: staff staff_pkey; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.staff
    ADD CONSTRAINT staff_pkey PRIMARY KEY (staffid);


--
-- Name: staff staff_username_key; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.staff
    ADD CONSTRAINT staff_username_key UNIQUE (username);


--
-- Name: transportasi transportasi_pkey; Type: CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.transportasi
    ADD CONSTRAINT transportasi_pkey PRIMARY KEY (transportasiid);


--
-- Name: akomodasi akomodasi_paketid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.akomodasi
    ADD CONSTRAINT akomodasi_paketid_fkey FOREIGN KEY (paketid) REFERENCES public.paketperjalanan(paketid) ON DELETE CASCADE;


--
-- Name: pembayaran pembayaran_jamaahid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_jamaahid_fkey FOREIGN KEY (jamaahid) REFERENCES public.jamaah(jamaahid) ON DELETE CASCADE;


--
-- Name: pembayaran pembayaran_paketid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_paketid_fkey FOREIGN KEY (paketid) REFERENCES public.paketperjalanan(paketid) ON DELETE CASCADE;


--
-- Name: pendaftaran pendaftaran_jamaahid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pendaftaran
    ADD CONSTRAINT pendaftaran_jamaahid_fkey FOREIGN KEY (jamaahid) REFERENCES public.jamaah(jamaahid) ON DELETE CASCADE;


--
-- Name: pendaftaran pendaftaran_paketid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pendaftaran
    ADD CONSTRAINT pendaftaran_paketid_fkey FOREIGN KEY (paketid) REFERENCES public.paketperjalanan(paketid) ON DELETE CASCADE;


--
-- Name: pengurusanvisa pengurusanvisa_jamaahid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pengurusanvisa
    ADD CONSTRAINT pengurusanvisa_jamaahid_fkey FOREIGN KEY (jamaahid) REFERENCES public.jamaah(jamaahid) ON DELETE CASCADE;


--
-- Name: pengurusanvisa pengurusanvisa_staffid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.pengurusanvisa
    ADD CONSTRAINT pengurusanvisa_staffid_fkey FOREIGN KEY (staffid) REFERENCES public.staff(staffid) ON DELETE SET NULL;


--
-- Name: promosi promosi_paketid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.promosi
    ADD CONSTRAINT promosi_paketid_fkey FOREIGN KEY (paketid) REFERENCES public.paketperjalanan(paketid) ON DELETE CASCADE;


--
-- Name: transportasi transportasi_paketid_fkey; Type: FK CONSTRAINT; Schema: public; Owner: muhammad
--

ALTER TABLE ONLY public.transportasi
    ADD CONSTRAINT transportasi_paketid_fkey FOREIGN KEY (paketid) REFERENCES public.paketperjalanan(paketid) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict P3gd9ceZVi2wsaXPXww0tR1B3AJ2gtiW62iYa6BfrRhVdjjceUhxA2DQDfa0sRL

