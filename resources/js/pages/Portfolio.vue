<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
//import '../../css/portfolio.css';
import NavBar from '@/components/portfolio/NavBar.vue';
import IntroSection from '@/components/portfolio/IntroSection.vue';
import AboutSection from '@/components/portfolio/AboutSection.vue';
import SkillsSection from '@/components/portfolio/SkillsSection.vue';
import ProjectsSection from '@/components/portfolio/ProjectsSection.vue';
import ExperienceSection from '@/components/portfolio/ExperienceSection.vue';
import ContactSection from '@/components/portfolio/ContactSection.vue';
import SiteFooter from '@/components/portfolio/SiteFooter.vue';

defineProps<{ projects: any[] }>();
</script>

<template>
  <Head title="Ivy Pagcaliwagan | Portfolio" />
  <div class="min-h-screen bg-background text-foreground scroll-smooth">
    <NavBar />
    <IntroSection />
    <AboutSection />
    <SkillsSection />
    <ProjectsSection :projects="projects" />
    <ExperienceSection />
    <ContactSection />
    <SiteFooter />
  </div>
</template>