def rTI(s: str) -> int:
    rm = {
        'I': 1, 'V': 5, 'X': 10, 'L': 50,
        'C': 100, 'D': 500, 'M': 1000
    }
    total = 0
    length = len(s)
    for i in range(length):
        if i + 1 < length and rm[s[i]] < rm[s[i+1]]:
            total -= rm[s[i]]
        else:
            total += rm[s[i]]   
    return total
liczbaR = input("Wprowadź liczbę rzymską: ").upper()
wynik = rTI(liczbaR)
print(f"Liczba rzymska {liczbaR} to arabsko: {wynik}")
