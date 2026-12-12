<div>
    <div class="grid gap-5 md:grid-cols-2">
        <div class="card p-6">
            <span class="icon-badge"><x-icon name="eye" /></span>
            <h2 class="mt-3">Our vision</h2>
            <p class="mt-2">A Malawi where mental wellness is understood, valued and accessible, and where every person has the opportunity to feel supported, included and able to thrive.</p>
        </div>
        <div class="card p-6">
            <span class="icon-badge !bg-leaf-50 !text-leaf-700"><x-icon name="target" /></span>
            <h2 class="mt-3">Our mission</h2>
            <p class="mt-2">To promote mental wellness and social wellbeing through awareness, peer support, youth empowerment, community outreach and inclusive initiatives that help people access support, build resilience and grow.</p>
        </div>
    </div>
    <blockquote class="mt-5 rounded-xl bg-brand-800 p-6 text-center text-brand-100">
        <p class="eyebrow !text-leaf-100">Our guiding statement</p>
        <p class="mt-2 text-xl italic text-white">&ldquo;A place to breathe, heal and grow.&rdquo;</p>
        <p class="mx-auto mt-2 max-w-lg text-sm">An environment where people can pause, feel heard, find support and take positive steps forward.</p>
    </blockquote>
    @if ($full)
        <h2 class="mt-10">Our goals</h2>
        <ul class="mt-4 grid gap-3 sm:grid-cols-2">
            @foreach ([
                ['megaphone', 'Increase understanding of mental health and mental wellness through accessible awareness and education.'],
                ['messages-square', 'Create safe and respectful opportunities for people to share experiences and access peer support.'],
                ['sprout', 'Empower young people with life skills, leadership, confidence and personal development opportunities.'],
                ['users', 'Promote social wellbeing, inclusion and supportive relationships in communities and learning environments.'],
                ['map-pinned', 'Conduct community outreach to listen to local needs, share information and connect people with relevant support.'],
                ['briefcase', 'Encourage workplace and organisational wellness through awareness and supportive practices.'],
                ['handshake', 'Build partnerships with schools, universities, community organisations, professionals, public institutions and other stakeholders.'],
                ['hospital', 'Work towards the long-term goal of making mental health support and facilities more accessible across Malawi.'],
            ] as [$icon, $goal])
                <li class="card flex gap-3 p-4"><x-icon :name="$icon" class="mt-1 size-5 text-leaf-700" /><span class="text-sm leading-6">{{ $goal }}</span></li>
            @endforeach
        </ul>
    @endif
</div>
