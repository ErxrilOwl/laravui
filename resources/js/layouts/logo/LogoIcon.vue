<script setup lang="ts">
import LogoIcon from '../../assets/favico.svg';
import { Link } from '@inertiajs/vue3';
</script>
<template>
    <div class="logo lh-0">
        <Link to="/">
            <img  width="40" :src="LogoIcon" alt="home"/>
        </Link>
    </div>
</template>
