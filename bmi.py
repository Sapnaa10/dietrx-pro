import sys

weight = float(sys.argv[1])
feet = float(sys.argv[2])
inches = float(sys.argv[3])

# Convert feet & inches to meters
total_inches = (feet * 12) + inches
height_m = total_inches * 0.0254

bmi = weight / (height_m * height_m)

if bmi < 18.5:
    category = "Underweight"
elif bmi < 25:
    category = "Normal"
elif bmi < 30:
    category = "Overweight"
else:
    category = "Obese"

print(f"{bmi:.2f}")
print(category)