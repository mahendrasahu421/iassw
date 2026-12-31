<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutWhoWeAreTest extends TestCase
{
    public function test_who_we_are_page_renders_with_figma_second_section(): void
    {
        $response = $this->get('/about/who-we-are');
        $response->assertStatus(200);

        // First Section: Hero banner
        $response->assertSee('Who We Are');
        $response->assertSee('The worldwide association of schools of social work');

        // Dedicated Breadcrumbs
        $response->assertSee('Home');
        $response->assertSee('About Us');

        // Second Section: Figma Screenshot Elements
        $response->assertSee('Global Association');
        $response->assertSee('Strengthening Social Work Education');
        $response->assertSee('Global Advocacy Together');
        $response->assertSee('The International Association of Schools of Social Work (IASSW) is the worldwide association of schools of social work, educators, and academic institutions.');
        $response->assertSee('Founded in 1928, IASSW promotes the development of social work education throughout the world');
        $response->assertSee('With members spanning across every continent, we connect academic institutions and scholars');
        
        // Two Stats
        $response->assertSee('95+ Years');
        $response->assertSee('OF GLOBAL LEADERSHIP');
        $response->assertSee('500+');
        $response->assertSee('MEMBER INSTITUTIONS');

        // Right side Globe card
        $response->assertSee('International Collaboration');
        $response->assertSee('Educators convening at the World Social Work Conference');
        $response->assertSee('who-globe-optimized.png');

        // Third Section: Our Foundation (Vision & Mission)
        $response->assertSee('Our Foundation');
        $response->assertSee('Guiding principles that steer our commitment to global social development.');
        $response->assertSee('Our Vision');
        $response->assertSee('A world where social work education actively fosters human rights, social justice, equality, and sustainable development for all communities and individuals across the globe.');
        $response->assertSee('Our Mission');
        $response->assertSee('To promote excellence in social work education, research, and scholarship through international cooperation, robust standard-setting, and effective advocacy in global forums.');

        // Fourth Section: Our Purpose & International Role
        $response->assertSee('Global Leadership');
        $response->assertSee('Our Purpose &amp; International Role', false);
        $response->assertSee('As a recognized consultative body with the United Nations, IASSW bridges academic rigor with international policy to address systemic inequalities.');
        $response->assertSee('Global Standards');
        $response->assertSee('Establishing international benchmarks and guidelines for social work curriculum, field training, and academic integrity across member institutions.');
        $response->assertSee('International Advocacy');
        $response->assertSee('Representing the profession in global forums like the UN Economic and Social Council (ECOSOC), advocating for social welfare, dignity, and human rights.');
        $response->assertSee('Academic Collaboration');
        $response->assertSee('Fostering cross-border research partnerships, faculty exchanges, and regional networks between educators in the Global North and Global South.');
        $response->assertSee('Learn More');

        // Fifth Section: Key Areas of Work
        $response->assertSee('What We Do');
        $response->assertSee('Key Areas of Work');
        $response->assertSee('Our core pillars driving impactful change across global academic ecosystems.');
        $response->assertSee('Education &amp; Curriculum', false);
        $response->assertSee('Developing benchmark guidelines, syllabus toolkits, and teaching methodologies that respond to emerging global challenges such as climate migration and digital welfare.');
        $response->assertSee('Conferences &amp; Events', false);
        $response->assertSee('Organizing the biennial World Conference on Social Work and Social Development (SWSD) alongside IFSW and ICSW, uniting thousands of practitioners and scholars.');
        $response->assertSee('Publications &amp; Journals', false);
        $response->assertSee('Publishing peer-reviewed academic literature including');
        $response->assertSee('Committees &amp; Task Forces', false);
        $response->assertSee('Empowering specialized working groups dedicated to human rights, disaster social work, ethics, and gender equality in social work education.');

        // Sixth Section: Join Our Global Network
        $response->assertSee('Join Our Network');
        $response->assertSee('Join Our Global Network');
        $response->assertSee('Connect your school, faculty, or practice with thousands of social work educators worldwide. Gain voting rights, grant access, and collaborative research opportunities.');
        $response->assertSee('Become a Member');
        $response->assertSee(url('/members/join'));
    }

    public function test_about_page_also_includes_updated_who_we_are_section(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);

        $response->assertSee('Global Association');
        $response->assertSee('Strengthening Social Work Education');
        $response->assertSee('Global Advocacy Together');
        $response->assertSee('95+ Years');
        $response->assertSee('500+');
        $response->assertSee('International Collaboration');
    }
}
