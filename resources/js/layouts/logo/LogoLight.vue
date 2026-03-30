<script setup lang="ts">
import LightLogo from '../../assets/favico.svg';
import { Link } from '@inertiajs/vue3';
</script>
<template>
    <div class="logo lh-normal">
        <Link class="flex items-center gap-2" to="/">
            <img width="35" :src="LightLogo" alt="home" /><span class="text-xl">Laravui</span>
        </Link>
    </div>
</template>
