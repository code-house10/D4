import os
import re

# Paths
FRONT_LAYOUT = 'resources/views/layouts/front.blade.php'
WELCOME_VIEW = 'resources/views/welcome.blade.php'
INDEX_PATH = '../index.html'

try:
    # Read index.html
    print(f"Reading from {INDEX_PATH}...")
    with open(INDEX_PATH, 'r', encoding='utf-8') as f:
        full_html = f.read()
    
    # Fix Assets & Routes
    def fix_content(content):
        # Assets
        content = re.sub(r'src="assets/([^"]+)"', r'src="{{ asset(\'assets/\1\') }}"', content)
        content = re.sub(r'href="assets/([^"]+)"', r'href="{{ asset(\'assets/\1\') }}"', content)
        content = re.sub(r'url\((["\']?)assets/([^)]+)\1\)', r'url({{ asset(\'assets/\2\') }})', content)
        # Routes
        content = content.replace('href="index-ar.html"', 'href="{{ route(\'home\') }}"')
        content = content.replace('href="index.html"', 'href="{{ route(\'home\') }}"')
        return content

    full_html_fixed = fix_content(full_html)

    # Define Split Points
    # We look for the comment <!-- ===== HERO SLIDER ===== -->
    # And <!-- ===== FOOTER ===== -->
    start_marker = '<!-- ===== HERO SLIDER ===== -->'
    end_marker = '<!-- ===== FOOTER ===== -->'

    start_idx = full_html_fixed.find(start_marker)
    end_idx = full_html_fixed.find(end_marker)

    if start_idx == -1 or end_idx == -1:
        print("Markers not found! Dumping first 500 chars needed for debugging:")
        print(full_html_fixed[:500])
        exit(1)

    # Split
    head_part = full_html_fixed[:start_idx]
    body_part = full_html_fixed[start_idx:end_idx]
    foot_part = full_html_fixed[end_idx:]

    # Create Layout
    layout_content = head_part + '\n    {{ $slot }}\n\n' + foot_part
    os.makedirs(os.path.dirname(FRONT_LAYOUT), exist_ok=True)
    with open(FRONT_LAYOUT, 'w', encoding='utf-8') as f:
        f.write(layout_content)
    print(f"Created {FRONT_LAYOUT}")

    # Create Welcome View
    welcome_content = "<x-front-layout>\n" + body_part + "\n</x-front-layout>"
    with open(WELCOME_VIEW, 'w', encoding='utf-8') as f:
        f.write(welcome_content)
    print(f"Created {WELCOME_VIEW}")

except Exception as e:
    print(f"Error: {e}")
    exit(1)
