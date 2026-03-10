import google.generativeai as genai

# ambil model
model = genai.GenerativeModel("gemini-3-flash-preview")

# menggunakan key API sendiri
genai.configure(api_key="AIzaSyBhe2bCs9oMzOBrKrvUJTpo69V31S68PBc")

# pertanyaan
ask = input("Mau tanya apa?")

# mengelolah isi dari pertanyaan
response = model.generate_content(ask)\

# Output
print(response.text)