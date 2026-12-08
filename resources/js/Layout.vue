<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <header>
        <nav aria-label="Navegação principal">
            <Link href="/" class="brand">yuri@blog:~$</Link>
            <Link href="/sobre">Sobre</Link>
        </nav>
    </header>
    <main><slot /></main>
    <footer>Yuri Fialho · Notas de desenvolvimento</footer>
</template>
