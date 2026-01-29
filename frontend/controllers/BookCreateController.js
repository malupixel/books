(function () {
  'use strict';

  angular
    .module('booksApp')
    .controller('BookCreateController', ['$location', 'BookApi', function ($location, BookApi) {
      var vm = this;
      vm.book = {
        author: '',
        country: '',
        language: '',
        link: '',
        pages: null,
        title: '',
        year: null
      };
      vm.imageFile = null;
      vm.submitting = false;
      vm.success = null;
      vm.error = null;
      vm.errors = {};

      vm.submit = function (form) {
        vm.error = null;
        vm.success = null;
        vm.errors = {};

        if (form.$invalid) {
          vm.error = 'Uzupełnij wymagane pola.';
          return;
        }

        if (!vm.imageFile) {
          vm.error = 'Dodaj zdjęcie okładki.';
          return;
        }

        var formData = new FormData();
        Object.keys(vm.book).forEach(function (key) {
          if (vm.book[key] !== null && vm.book[key] !== undefined) {
            formData.append(key, vm.book[key]);
          }
        });
        formData.append('image', vm.imageFile);

        vm.submitting = true;
        BookApi.create(formData, true)
          .then(function () {
            vm.success = 'Książka została dodana.';
            $location.path('/books');
          })
          .catch(function (response) {
            if (response && response.data) {
              vm.errors = response.data.errors || response.data;
            }
            vm.error = 'Nie udało się dodać książki.';
          })
          .finally(function () {
            vm.submitting = false;
          });
      };
    }]);
})();
