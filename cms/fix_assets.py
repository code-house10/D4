import re

file_path = 'resources/views/welcome.blade.php'

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace src="assets/..." with src="{{ asset('assets/...') }}"
content = re.sub(r'src="assets/([^"]+)"', r'src="{{ asset(\'assets/\1\') }}"', content)

# Replace href="assets/..." with href="{{ asset('assets/...') }}"
# Be careful not to replace other hrefs (though they shouldn't start with assets/)
content = re.sub(r'href="assets/([^"]+)"', r'href="{{ asset(\'assets/\1\') }}"', content)

# Replace url(assets/...) or url('assets/...')
content = re.sub(r'url\((["\']?)assets/([^)]+)\1\)', r'url({{ asset(\'assets/\2\') }})', content)

# Replace index-ar.html with route('home')
content = content.replace('href="index-ar.html"', 'href="{{ route(\'home\') }}"')
content = content.replace('href="index.html"', 'href="{{ route(\'home\') }}"')

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Assets updated successfully.")
