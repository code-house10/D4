import re

WELCOME_PATH = 'resources/views/welcome.blade.php'

# Use a default generic image if none exists
DEFAULT_IMG = "asset('assets/images/defaults/service.jpg')"

with open(WELCOME_PATH, 'r', encoding='utf-8') as f:
    lines = f.readlines()

new_lines = []
in_services_items = False
in_blog_items = False
services_injected = False
blog_injected = False

# Helpers
def get_service_blade():
    return """                    @foreach($services as $service)
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="service-card-two">
                            <div class="service-card-two__image">
                                <div class="service-card-two__image__inner">
                                    <img src="{{ $service->media->first()?->url ?? asset('assets/images/logo-light-3.png') }}"
                                        alt="{{ $service->name }}">
                                    <a href="{{ route('services.show', $service) }}" class="service-card-two__image__overlay"></a>
                                    <a href="{{ route('services.show', $service) }}" class="service-card-two__btn">
                                        <span class="service-card-two__btn__icon"><i
                                                class="icon-right-arrow-up"></i></span>
                                    </a>
                                </div>
                                <div class="service-card-two__image__shape"></div>
                            </div>
                            <div class="service-card-two__content">
                                <div class="service-card-two__content__inner">
                                    <h3 class="service-card-two__title">
                                        <a href="{{ route('services.show', $service) }}">{{ $service->name }}</a>
                                    </h3>
                                    <p class="service-card-two__text">{{ Str::limit($service->description, 100) }}</p>
                                </div>
                                <div class="service-card-two__bottom">
                                    <div class="service-card-two__icon-box">
                                        <span class="service-card-two__icon"><i class="icon-delivery-truck"></i></span>
                                    </div>
                                    <div class="service-card-two__shape-box">
                                        <img src="{{ asset('assets/images/shapes/service-card-shape.png') }}" alt="shape"
                                            class="service-card-two__shape-1">
                                        <img src="{{ asset('assets/images/shapes/service-card-shape-2-1.png') }}" alt="shape"
                                            class="service-card-two__shape-2">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
"""

def get_blog_blade():
    return """                    @foreach($posts as $post)
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ $post->featuredImage->first()?->url ?? asset('assets/images/logo-light-3.png') }}" alt="{{ $post->title }}">
                                <a href="{{ route('posts.show', $post) }}" class="blog-card-two__image__link"><span class="sr-only">{{ $post->title }}</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">{{ $post->created_at->format('d') }}</span>
                                        <span class="blog-card-two__date__month">{{ $post->created_at->format('M') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                                <p class="blog-card-two__text">{{ Str::limit($post->excerpt, 100) }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
"""

# State Machine to skip lines
# We need to detect:
# Services: <div class="services-two__carousel ..."> [START SKIP] ... [STOP SKIP] at closing div of carousel? 
# The closing div is indented.
# Services Section starts with: `<section class="services-two`
# Carousel starts: `<div class="services-two__carousel`
# Inner items: `<div class="item ...`

# Blog Section starts: `<div class="blog-two`
# Container -> Row
# Inner items: `<div class="col-md-6`

in_services_section = False
in_services_carousel = False

in_blog_section = False
in_blog_row = False

for line in lines:
    stripped = line.strip()
    
    # Track Services Section
    if 'section class="services-two"' in line:
        in_services_section = True
    if 'section class="video-one"' in line: # Next section
        in_services_section = False
        in_services_carousel = False

    # Track Services Carousel
    if in_services_section and 'class="services-two__carousel' in line:
        in_services_carousel = True
        new_lines.append(line)
        # Inject Blade here
        new_lines.append(get_service_blade())
        continue

    # Skip logic for Services Items
    if in_services_carousel:
        # We want to skip all existing <div class="item ..."> blocks
        # We stop skipping when we see the closing </div> of the carousel.
        # This is hard to detect by line count. 
        # But we know the closing div usually follows the last item.
        # Actually, finding the closing div is the hard part.
        # Let's assume the indentation matches or looking for specific markers.
        # The carousel ends right before `<section class="video-one"`? No.
        # It ends at line 458 in previous view (Step 290). `</div>` then `</div>` then `</section>`.
        
        # Simpler approach:
        # Skip ANY line that starts with `<div class="item` inside the carousel?
        # And any line bounded by it.
        # Just dropping the entire content until we see `</div>` that closes the carousel might be risky if we match wrong div.
        
        # Alternative: We already injected the blade content. Now we just suppress EVERYTHING until we hit `</div>` that matches the carousel indentation?
        # The carousel line indentation: `                <div class="services-two__carousel...` (16 spaces).
        # The closing div: `                </div>` (16 spaces).
        
        if line.startswith('                </div>'): # Matches indentation of carousel open?
            # Before this closing div, we might have skipped items.
            in_services_carousel = False # Stop skipping
            new_lines.append(line) # Add the closing div
            continue
        else:
            # Skip content inside carousel
            continue

    # Track Blog Section
    if 'class="blog-two"' in line:
        in_blog_section = True
    if 'section class="cta-one"' in line: # Next section
        in_blog_section = False
        in_blog_row = False

    # Track Blog Row
    if in_blog_section and 'class="row gutter-y-30"' in line:
        in_blog_row = True
        new_lines.append(line)
        new_lines.append(get_blog_blade())
        continue
        
    if in_blog_row:
        # Skip cols until closing div of row
        # Row indentation: `                <div class="row gutter-y-30">` (16 spaces)
        # Closing div: `                </div>` (16 spaces)
        if line.startswith('                </div>'):
            in_blog_row = False
            new_lines.append(line)
            continue
        else:
            continue

    new_lines.append(line)

with open(WELCOME_PATH, 'w', encoding='utf-8') as f:
    f.writelines(new_lines)

print("Injected dynamic content.")
