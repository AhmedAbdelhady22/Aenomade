<x-layouts.public
    :title="$brand->name().' — Digital growth systems'"
    meta-description="Websites, marketing, and digital systems designed to turn attention into customers."
>
    <x-home.hero :brand="$brand" />
    <x-home.trust />
    <x-home.system :explorer="$explorer" />
    <x-home.explorer :explorer="$explorer" :brand="$brand" />
    <x-home.needs :needs="$needs" :explorer="$explorer" />
    <x-home.work :case-studies="$caseStudies" />
    <x-home.audit :brand="$brand" />
    <x-home.process :stages="$process" />
    <x-home.cta :brand="$brand" />
</x-layouts.public>
