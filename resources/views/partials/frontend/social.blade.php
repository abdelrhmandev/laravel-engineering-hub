 @php
     $social = app('social_settings');
 @endphp
 @if (!empty($social['social_facebook']))
     <a href="{{ $social['social_facebook'] }}" aria-label="Facebook" class="{{ $class }}" target="_blank"
         rel="noopener noreferrer">
         <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
             <path
                 d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0 0 22 12z"
                 fill="currentColor" />
         </svg>
     </a>
 @endif

 @if (!empty($social['social_instagram']))
     <a href="{{ $social['social_instagram'] }}" aria-label="Instagram" class="{{ $class }}" target="_blank"
         rel="noopener noreferrer">
         <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
             <rect x="3.2" y="3.2" width="17.6" height="17.6" rx="5" fill="none" stroke="currentColor"
                 stroke-width="1.7" />
             <circle cx="12" cy="12" r="4.1" fill="none" stroke="currentColor" stroke-width="1.7" />
             <circle cx="17.3" cy="6.7" r="1.15" fill="currentColor" />
         </svg>
     </a>
 @endif

 @if (!empty($social['social_linkedin']))
     <a href="{{ $social['social_linkedin'] }}" aria-label="LinkedIn" class="{{ $class }}" target="_blank"
         rel="noopener noreferrer">
         <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
             <path
                 d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3V9zm7 0h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.78 2.65 4.78 6.1V21h-4v-5.4c0-1.3-.03-2.95-1.8-2.95s-2.07 1.4-2.07 2.85V21h-4V9z"
                 fill="currentColor" />
         </svg>
     </a>
 @endif

 @if (!empty($social['social_youtube']))
     <a href="{{ $social['social_youtube'] }}" aria-label="YouTube" class="{{ $class }}" target="_blank"
         rel="noopener noreferrer">
         <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
             <path
                 d="M23 12s0-3.2-.4-4.7a2.5 2.5 0 0 0-1.8-1.8C19.3 5 12 5 12 5s-7.3 0-8.8.5a2.5 2.5 0 0 0-1.8 1.8C1 8.8 1 12 1 12s0 3.2.4 4.7c.2.9.9 1.6 1.8 1.8C4.7 19 12 19 12 19s7.3 0 8.8-.5a2.5 2.5 0 0 0 1.8-1.8c.4-1.5.4-4.7.4-4.7zM9.8 15.2V8.8l6 3.2-6 3.2z"
                 fill="currentColor" />
         </svg>
     </a>
 @endif
 @if (!empty($social['social_x']))
     <a href="{{ $social['social_x'] }}" aria-label="X" class="{{ $class }}" target="_blank"
         rel="noopener noreferrer">
         <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true">
             <path
                 d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231 5.45-6.231zm-1.161 17.52h1.833L7.084 4.126H5.117l11.966 15.644z"
                 fill="currentColor"></path>
         </svg>
     </a>
 @endif
