<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About</h3>
                <p>Website portofolio pribadi berbasis database Laravel untuk UAS Praktik PPLG.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('skills') }}">Skills</a></li>
                    <li><a href="{{ route('projects') }}">Projects</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Tech Stack</h3>
                <div class="tech-icons">
                    <span>Laravel</span><span>PHP</span><span>MySQL</span>
                    <span>JavaScript</span><span>HTML5</span><span>CSS3</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ $user->name ?? 'Portofolio' }}. All rights reserved. | UAS PPLG</p>
        </div>
    </div>
</footer>