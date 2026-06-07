<template>
    <Head :title="pageTitle"/>

    <div>
        <GuestNavbar/>

        <main>
            <!-- Hero Section with warm bakery background -->
            <div
                class="relative pt-16 pb-32 flex content-center items-center justify-center min-h-screen-75"
            >
                <div
                    class="absolute top-0 w-full h-full bg-center bg-cover"
                    :style="{ backgroundImage: `url(${loyangBanner})` }"
                >
                    <span id="blackOverlay" class="w-full h-full absolute opacity-70 bg-stone-900"></span>
                </div>
                <div class="container relative mx-auto">
                    <div class="items-center flex flex-wrap">
                        <div class="w-full lg:w-8/12 px-4 ml-auto mr-auto text-center">
                            <div class="pr-12">
                                <h1 class="text-white font-extrabold text-5xl leading-tight">
                                    Cetakan & Loyang Kue Premium
                                </h1>
                                <p class="mt-4 text-lg text-amber-100">
                                    Wadah dan cetakan berkualitas tinggi untuk menampung adonan kue dan roti Anda secara sempurna saat dipanggang di dalam oven atau dikukus. Hasilkan panggangan yang matang merata, mengembang indah, dan mudah dilepaskan.
                                </p>
                                <Link
                                    :href="$page.props.auth.user ? route('dashboard') : route('login')"
                                    class="mt-6 inline-block bg-amber-500 hover:bg-amber-600 text-stone-900 active:bg-amber-700 text-sm font-bold uppercase px-6 py-3 rounded-lg shadow-lg hover:shadow-xl outline-none focus:outline-none ease-linear transition-all duration-150"
                                >
                                    Masuk ke Inventaris Loyang
                                    <i class="fas fa-arrow-alt-circle-right ml-1"></i>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="top-auto bottom-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden h-70-px"
                    style="transform: translateZ(0);"
                >
                    <svg
                        class="absolute bottom-0 overflow-hidden"
                        xmlns="http://www.w3.org/2000/svg"
                        preserveAspectRatio="none"
                        version="1.1"
                        viewBox="0 0 2560 100"
                        x="0"
                        y="0"
                    >
                        <polygon
                            class="text-amber-50/50 fill-current"
                            points="2560 0 2560 100 0 100"
                        ></polygon>
                    </svg>
                </div>
            </div>

            <!-- Categories / Product Types Section -->
            <section class="pb-20 bg-stone-100 -mt-24">
                <div class="container mx-auto px-4">
                    <div class="flex flex-wrap">
                        <div class="lg:pt-12 pt-6 w-full md:w-4/12 px-4 text-center">
                            <div
                                class="relative flex flex-col min-w-0 break-words bg-white w-full mb-8 shadow-lg rounded-lg border-t-4 border-amber-500 hover:transform hover:-translate-y-1 transition-all duration-300"
                            >
                                <div class="px-4 py-5 flex-auto">
                                    <div
                                        class="text-white p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-amber-500"
                                    >
                                        <i class="fas fa-bread-slice"></i>
                                    </div>
                                    <h6 class="text-xl font-bold text-stone-800">Loyang Roti & Loaf</h6>
                                    <p class="mt-2 mb-4 text-stone-600">
                                        Didesain khusus dengan sirkulasi udara optimal untuk menghasilkan roti dengan tekstur luar renyah dan bagian dalam lembut.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="w-full md:w-4/12 px-4 text-center">
                            <div
                                class="relative flex flex-col min-w-0 break-words bg-white w-full mb-8 shadow-lg rounded-lg border-t-4 border-amber-500 hover:transform hover:-translate-y-1 transition-all duration-300"
                            >
                                <div class="px-4 py-5 flex-auto">
                                    <div
                                        class="text-white p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-amber-500"
                                    >
                                        <i class="fas fa-birthday-cake"></i>
                                    </div>
                                    <h6 class="text-xl font-bold text-stone-800">Cetakan Kue Presisi</h6>
                                    <p class="mt-2 mb-4 text-stone-600">
                                        Berbagai pilihan cetakan bulat, kotak, hingga bundt bermotif dengan detail presisi untuk kreasi bolu dan kue cantik Anda.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="lg:pt-12 pt-6 w-full md:w-4/12 px-4 text-center">
                            <div
                                class="relative flex flex-col min-w-0 break-words bg-white w-full mb-8 shadow-lg rounded-lg border-t-4 border-amber-500 hover:transform hover:-translate-y-1 transition-all duration-300"
                            >
                                <div class="px-4 py-5 flex-auto">
                                    <div
                                        class="text-white p-3 text-center inline-flex items-center justify-center w-12 h-12 mb-5 shadow-lg rounded-full bg-amber-500"
                                    >
                                        <i class="fas fa-cookie"></i>
                                    </div>
                                    <h6 class="text-xl font-bold text-stone-800">Loyang Bongkar Pasang</h6>
                                    <p class="mt-2 mb-4 text-stone-600">
                                        Sangat fleksibel dan mudah dilepas (easy release), sangat ideal untuk cheesecake, mousse, dan hidangan penutup lembut lainnya.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Highlight Section (Why Choose Us) -->
                    <div class="flex flex-wrap items-center mt-32">
                        <div class="w-full md:w-5/12 px-4 mr-auto ml-auto">
                            <div
                                class="text-amber-600 p-3 text-center inline-flex items-center justify-center w-16 h-16 mb-6 shadow-lg rounded-full bg-amber-100"
                            >
                                <i class="fas fa-thumbs-up text-xl"></i>
                            </div>
                            <h3 class="text-3xl mb-2 font-bold leading-normal text-stone-800">
                                Mengapa Memilih Loyang Kami?
                            </h3>
                            <p
                                class="text-lg font-light leading-relaxed mt-4 mb-4 text-stone-600"
                            >
                                Kami memahami bahwa loyang bukan sekadar wadah, melainkan kunci sukses agar adonan kue dan roti mengembang sempurna. Loyang kami diproduksi menggunakan bahan carbon steel tebal bermutu tinggi atau aluminium food-grade yang aman bagi kesehatan keluarga.
                            </p>
                            <p
                                class="text-lg font-light leading-relaxed mt-0 mb-4 text-stone-600"
                            >
                                Dilengkapi dengan teknologi lapisan anti-lengket (non-stick coating) premium, adonan kue Anda tidak akan menempel, membuat proses mengeluarkan kue menjadi sangat mudah dan menjaga bentuk kue tetap utuh sempurna.
                            </p>
                        </div>

                        <div class="w-full md:w-4/12 px-4 mr-auto ml-auto">
                            <div
                                class="relative flex flex-col min-w-0 break-words bg-amber-600 w-full mb-6 shadow-lg rounded-lg"
                            >
                                <img
                                    alt="Loyang premium"
                                    :src="loyangInventoryService"
                                    class="w-full align-middle rounded-t-lg object-cover h-64"
                                />
                                <blockquote class="relative p-8 mb-4">
                                    <svg
                                        preserveAspectRatio="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 583 95"
                                        class="absolute left-0 w-full block h-95-px -top-94-px"
                                    >
                                        <polygon
                                            points="-30,95 583,95 583,65"
                                            class="text-amber-600 fill-current"
                                        ></polygon>
                                    </svg>
                                    <h4 class="text-xl font-bold text-white">
                                        Kualitas Terbaik Untuk Dapur Anda
                                    </h4>
                                    <p class="text-md font-light mt-2 text-amber-100">
                                        Menghadirkan loyang handal dengan ketahanan panas tinggi dan awet digunakan untuk kebutuhan dapur rumah tangga maupun industri bakery profesional.
                                    </p>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features details Section -->
            <section class="relative py-20 bg-white">
                <div
                    class="bottom-auto top-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden -mt-20 h-20"
                    style="transform: translateZ(0);"
                >
                    <svg
                        class="absolute bottom-0 overflow-hidden"
                        xmlns="http://www.w3.org/2000/svg"
                        preserveAspectRatio="none"
                        version="1.1"
                        viewBox="0 0 2560 100"
                        x="0"
                        y="0"
                    >
                        <polygon
                            class="text-white fill-current"
                            points="2560 0 2560 100 0 100"
                        ></polygon>
                    </svg>
                </div>

                <div class="container mx-auto px-4">
                    <div class="items-center flex flex-wrap">
                        <div class="w-full md:w-4/12 ml-auto mr-auto px-4">
                            <img
                                alt="Detail cetakan kue"
                                class="max-w-full rounded-lg shadow-lg object-cover h-96 w-full"
                                :src="loyangDetails"
                            />
                        </div>
                        <div class="w-full md:w-5/12 ml-auto mr-auto px-4">
                            <div class="md:pr-12">
                                <div
                                    class="text-amber-600 p-3 text-center inline-flex items-center justify-center w-16 h-16 mb-6 shadow-lg rounded-full bg-amber-100"
                                >
                                    <i class="fas fa-fire text-xl"></i>
                                </div>
                                <h3 class="text-3xl font-bold text-stone-800">Fitur & Keunggulan Utama</h3>
                                <p class="mt-4 text-lg leading-relaxed text-stone-600">
                                    Setiap loyang dirancang dengan presisi agar mendukung proses pemanggangan yang optimal dan efisien di dalam oven.
                                </p>
                                <ul class="list-none mt-6">
                                    <li class="py-2">
                                        <div class="flex items-center">
                                            <div>
                                                <span
                                                    class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-amber-600 bg-amber-100 mr-3">
                                                    <i class="fas fa-check"></i>
                                                </span>
                                            </div>
                                            <div>
                                                <h4 class="text-stone-700 font-semibold">
                                                    Bahan Tebal & Kokoh (Heavy-Duty Carbon Steel)
                                                </h4>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="py-2">
                                        <div class="flex items-center">
                                            <div>
                                                <span
                                                    class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-amber-600 bg-amber-100 mr-3">
                                                    <i class="fas fa-check"></i>
                                                </span>
                                            </div>
                                            <div>
                                                <h4 class="text-stone-700 font-semibold">
                                                    Lapisan Anti-Lengket Food-Grade Aman (PFOA Free)
                                                </h4>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="py-2">
                                        <div class="flex items-center">
                                            <div>
                                                <span
                                                    class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-amber-600 bg-amber-100 mr-3">
                                                    <i class="fas fa-check"></i>
                                                </span>
                                            </div>
                                            <div>
                                                <h4 class="text-stone-700 font-semibold">Konduktivitas Panas Sangat Baik & Merata</h4>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Testimonials Section -->
            <section class="pt-20 pb-48 bg-stone-50">
                <div class="container mx-auto px-4">
                    <div class="flex flex-wrap justify-center text-center mb-24">
                        <div class="w-full lg:w-6/12 px-4">
                            <h2 class="text-4xl font-bold text-stone-800">Apa Kata Para Baker?</h2>
                            <p class="text-lg leading-relaxed m-4 text-stone-600">
                                Dengar testimoni dari para chef kue, pemilik usaha bakery, dan penghobi kue yang mempercayakan panggangannya pada loyang kami.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap">
                        <div class="w-full md:w-6/12 lg:w-3/12 lg:mb-0 mb-12 px-4">
                            <div class="px-6 text-center">
                                <img
                                    alt="Chef Kue"
                                    :src="team1"
                                    class="shadow-lg rounded-full mx-auto max-w-120-px object-cover h-28 w-28"
                                />
                                <div class="pt-6">
                                    <h5 class="text-xl font-bold text-stone-800">Chef Haryo</h5>
                                    <p class="mt-1 text-sm text-stone-500 font-semibold uppercase tracking-wider">
                                        Professional Baker
                                    </p>
                                    <p class="mt-3 text-stone-600 italic">
                                        "Loyang roti tawarnya benar-benar kokoh. Roti matang merata dan sangat mudah dikeluarkan tanpa merusak kulit luar roti."
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="w-full md:w-6/12 lg:w-3/12 lg:mb-0 mb-12 px-4">
                            <div class="px-6 text-center">
                                <img
                                    alt="Pemilik Bakery"
                                    :src="team2"
                                    class="shadow-lg rounded-full mx-auto max-w-120-px object-cover h-28 w-28"
                                />
                                <div class="pt-6">
                                    <h5 class="text-xl font-bold text-stone-800">Siska Amelia</h5>
                                    <p class="mt-1 text-sm text-stone-500 font-semibold uppercase tracking-wider">
                                        Owner Siska Bakery
                                    </p>
                                    <p class="mt-3 text-stone-600 italic">
                                        "Cetakan muffin dan loyang bongkar pasangnya luar biasa. Sangat mempercepat proses produksi kue kami setiap harinya."
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="w-full md:w-6/12 lg:w-3/12 lg:mb-0 mb-12 px-4">
                            <div class="px-6 text-center">
                                <img
                                    alt="Home Baker"
                                    :src="team3"
                                    class="shadow-lg rounded-full mx-auto max-w-120-px object-cover h-28 w-28"
                                />
                                <div class="pt-6">
                                    <h5 class="text-xl font-bold text-stone-800">Ibu Rahma</h5>
                                    <p class="mt-1 text-sm text-stone-500 font-semibold uppercase tracking-wider">
                                        Home Baker Enthusiast
                                    </p>
                                    <p class="mt-3 text-stone-600 italic">
                                        "Bahan tebal dan anti-lengketnya tahan lama. Sangat mudah dibersihkan dan awet meskipun dipakai memanggang setiap hari."
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="w-full md:w-6/12 lg:w-3/12 lg:mb-0 mb-12 px-4">
                            <div class="px-6 text-center">
                                <img
                                    alt="Pastry Consultant"
                                    :src="team4"
                                    class="shadow-lg rounded-full mx-auto max-w-120-px object-cover h-28 w-28"
                                />
                                <div class="pt-6">
                                    <h5 class="text-xl font-bold text-stone-800">Chef Ronald</h5>
                                    <p class="mt-1 text-sm text-stone-500 font-semibold uppercase tracking-wider">
                                        Pastry Consultant
                                    </p>
                                    <p class="mt-3 text-stone-600 italic">
                                        "Sangat merekomendasikan loyang ini untuk skala bisnis maupun rumahan. Distribusi panasnya sempurna untuk bolu lembut."
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Product Showcase Info Section -->
            <section class="pb-20 relative block bg-stone-900">
                <div
                    class="bottom-auto top-0 left-0 right-0 w-full absolute pointer-events-none overflow-hidden -mt-20 h-20"
                    style="transform: translateZ(0);"
                >
                    <svg
                        class="absolute bottom-0 overflow-hidden"
                        xmlns="http://www.w3.org/2000/svg"
                        preserveAspectRatio="none"
                        version="1.1"
                        viewBox="0 0 2560 100"
                        x="0"
                        y="0"
                    >
                        <polygon
                            class="text-stone-900 fill-current"
                            points="2560 0 2560 100 0 100"
                        ></polygon>
                    </svg>
                </div>

                <div class="container mx-auto px-4 lg:pt-24 lg:pb-64">
                    <div class="flex flex-wrap text-center justify-center">
                        <div class="w-full lg:w-6/12 px-4">
                            <h2 class="text-4xl font-bold text-white">
                                Kategori Loyang Utama
                            </h2>
                            <p class="text-lg leading-relaxed mt-4 mb-4 text-stone-400">
                                Kami menyediakan berbagai macam loyang untuk mendukung kesuksesan memanggang kue dan roti Anda.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap mt-12 justify-center">
                        <div class="w-full lg:w-3/12 px-4 text-center">
                            <div
                                class="text-stone-900 p-3 w-12 h-12 shadow-lg rounded-full bg-amber-500 inline-flex items-center justify-center"
                            >
                                <i class="fas fa-bread-slice text-xl text-stone-900"></i>
                            </div>
                            <h6 class="text-xl mt-5 font-bold text-white">
                                Loyang Roti Tawar & Loaf
                            </h6>
                            <p class="mt-2 mb-4 text-stone-400 text-sm">
                                Dilengkapi penutup geser atau polos, cocok untuk roti tawar berbentuk kotak rapi atau melengkung alami.
                            </p>
                        </div>
                        <div class="w-full lg:w-3/12 px-4 text-center">
                            <div
                                class="text-stone-900 p-3 w-12 h-12 shadow-lg rounded-full bg-amber-500 inline-flex items-center justify-center"
                            >
                                <i class="fas fa-cookie-bite text-xl text-stone-900"></i>
                            </div>
                            <h5 class="text-xl mt-5 font-bold text-white">
                                Loyang Kue Kering
                            </h5>
                            <p class="mt-2 mb-4 text-stone-400 text-sm">
                                Permukaan datar berlesung pipit atau polos untuk sirkulasi udara panas sempurna agar nastar, kastengel, dan cookies renyah merata.
                            </p>
                        </div>
                        <div class="w-full lg:w-3/12 px-4 text-center">
                            <div
                                class="text-stone-900 p-3 w-12 h-12 shadow-lg rounded-full bg-amber-500 inline-flex items-center justify-center"
                            >
                                <i class="fas fa-birthday-cake text-xl text-stone-900"></i>
                            </div>
                            <h5 class="text-xl mt-5 font-bold text-white">
                                Cetakan Bolu & Muffin
                            </h5>
                            <p class="mt-2 mb-4 text-stone-400 text-sm">
                                Memiliki cup cetakan presisi tinggi untuk bolu kukus, muffin, cupcake, atau kue chiffon yang mengembang cantik sempurna.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact/Request Quote Section -->
            <section class="relative block py-24 lg:pt-0 bg-stone-900">
                <div class="container mx-auto px-4">
                    <div class="flex flex-wrap justify-center lg:-mt-64 -mt-48">
                        <div class="w-full lg:w-6/12 px-4">
                            <div
                                class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded-lg bg-stone-100"
                            >
                                <ContactForm/>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        <footer-component/>
    </div>
</template>

<script setup>
import GuestNavbar from "@/Components/Navbars/GuestNavbar.vue";
import FooterComponent from "@/Components/Footers/Footer.vue";
import team1 from "@/assets/img/team-1-800x800.jpg";
import team2 from "@/assets/img/team2.avif";
import team3 from "@/assets/img/team3.jpg";
import team4 from "@/assets/img/team4.jpg";
import {Head, Link} from "@inertiajs/vue3";
import ContactForm from "@/Components/ContactForm.vue";
import loyangInventoryService from "@/assets/img/loyang_inventory_service.png";
import loyangBanner from "@/assets/img/loyang_banner.png";
import loyangDetails from "@/assets/img/loyang_details.png";

defineProps({
    pageTitle: {
        type: String,
        required: true,
    }
});
</script>
