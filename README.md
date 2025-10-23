# Zadania:

1. Mamy niepustą tablicę A zawierającą N elementów.
   N jest z przedziału [1, 1 000], a każdy z N elementów tablicy A jest liczbą
   całkowitą z przedziału [-10 000, 10 000].
   Napisać funkcję fun($A) zwracającą k-krotną rotację elementów tablicy A
   (k jest liczbą naturalną).
   Jednokrotna rotacja tablicy to przesunięcie każdego elementu z pozycji j na
   pozycję j-1, a pierwszego elementu tablicy na pozycję ostatnią, np. A=[1,2,3],
   k=1, wynik: [2,3,1].

Funkcja rozwiązująca:

`` ArrayHelper::rotateArray(array $A, int $k): array``


2. Mamy niepustą tablicę A zawierającą N elementów.
   N jest z przedziału [1, 100 000], a każdy z N elementów tablicy A jest liczbą
   całkowitą z przedziału [-100 00, 100 000].
   Napisać funkcję fun($A) zwracającą ilość unikanych elementów w tablicy A.
   np. A=[1,2,1,4,2], wynik: 3. (różne elementy to: 1,2,4).

Funkcja rozwiązująca:

`` ArrayHelper::uniqueArrayElements(array $A, string $uniqueType = self::UNIQUE_TYPE_FLIP ): int``

3. Mamy niepustą tablicę A zawierającą N elementów.
   N jest z przedziału [1, 10 000], a każdy z N elementów tablicy A jest liczbą
   całkowitą z przedziału [1, 1 000 000].
   Napisać funkcję fun($A) zwracającą:
   a) true - jeśli w tablicy A występuje każda liczba z przedziału [1, N]
   b) false - w przeciwnym wypadku.
   np. A=[1,3,4], wynik false.
 

Funkcja rozwiązująca:

`` ArrayHelper::isPermutation($A): bool``

Autor: <a href="mailto:patryk@bendar.eu">Patryk Cieślak</a>
