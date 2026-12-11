
import './bootstrap';

import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';

import '../css/app.css';
import TomSelect from 'tom-select';
import 'tom-select/dist/css/tom-select.bootstrap5.css';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.pokemon-search').forEach((element) => {
        new TomSelect(element, {
            create: false,
            allowEmptyOption: true,
            maxOptions: 30,
            placeholder: 'Escribe el nombre de un Pokémon...',
            searchField: ['text'],
            sortField: {
                field: 'text',
                direction: 'asc'
            }
        });
    });
});
