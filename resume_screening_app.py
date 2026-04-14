import streamlit as st
import fitz  # PyMuPDF
import re
import pandas as pd

def extract_text_from_pdf(pdf_bytes):
    try:
        pdf = fitz.open(stream=pdf_bytes, filetype="pdf")
        text = ""
        for page in pdf:
            text += page.get_text()
        return text
    except Exception as e:
        print(f"Error extracting text with PyMuPDF: {e}")
        return None

def extract_contact_info(text):
    email_regex = r"[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
    phone_regex = r"(\+\d{1,2}\s?)?\(?\d{3}\)?[\s.-]?\d{3}[\s.-]?\d{4}"

    email = re.search(email_regex, text)
    phone = re.search(phone_regex, text)

    return email.group(0) if email else None, phone.group(0) if phone else None

def extract_skills(text, skills_list):
    found_skills = [skill for skill in skills_list if re.search(r"\b" + re.escape(skill) + r"\b", text, re.IGNORECASE)]
    return found_skills

def skill_match_score(resume_skills, required_skills):
    required = set([s.lower() for s in required_skills])
    found = set([s.lower() for s in resume_skills])
    if not required:
        return 0.0
    return len(required & found)/len(required)

def compute_score(resume, jd_requirements, weights):
    skill_score = skill_match_score(resume['skills'], jd_requirements['skills'])
    exp_score = min(resume.get('years_experience',0)/jd_requirements.get('min_years',1), 1.0)
    edu_score = 1.0 if resume.get('education_match',False) else 0.0
    combined = weights['skill']*skill_score + weights['exp']*exp_score + weights['edu']*edu_score
    return combined * 100


st.title("Resume Screening By Nikhil")

jd_text = st.text_area("Paste Associate Engineer Job Description here")

uploaded_files = st.file_uploader("Upload resumes (PDF)", type=["pdf"], accept_multiple_files=True)

if jd_text and uploaded_files:
    # Dummy skills and weights (replace with actual extraction logic)
    required_skills = ["Python", "Git", "SQL", "Docker"]
    jd_requirements = {'skills': required_skills, 'min_years': 2}
    weights = {'skill': 0.6, 'exp': 0.3, 'edu': 0.1}

    resume_data = []

    for uploaded_file in uploaded_files:
        bytes_data = uploaded_file.read()
        text = extract_text_from_pdf(bytes_data)

        if text:
            email, phone = extract_contact_info(text)
            skills_list = ["Python", "Java", "C++", "Git", "SQL", "Docker", "AWS", "Linux"]  # Expanded skills list
            skills = extract_skills(text, skills_list)

            # Dummy data for now (replace with actual parsing logic)
            resume = {
                "file_name": uploaded_file.name,
                "name": "Unknown",
                "email": email,
                "phone": phone,
                "years_experience": 1,
                "skills": skills,
                "education_match": False,
                "raw_text": text
            }

            resume["score"] = compute_score(resume, jd_requirements, weights)
            resume_data.append(resume)

    df = pd.DataFrame(resume_data)
    df = df.sort_values(by="score", ascending=False)

    st.header("Ranked Resumes")
    st.dataframe(
        df[["file_name", "name", "email", "score", "skills"]],
        column_config={
            "file_name": "File Name",
            "name": "Name",
            "email": "Email",
            "score": st.column_config.NumberColumn("Score", format="%.2f"),
            "skills": "Skills"
        },
        hide_index=True,
    )

    @st.cache_data
    def convert_df(df):
        return df.to_csv().encode('utf-8')

    csv = convert_df(df)

    st.download_button(
       "Download results as CSV",
       csv,
       "resume_screening_results.csv",
       "text/csv",
       key='download-csv'
    )

    with st.expander("See raw data"):
        st.write(df.to_dict(orient="records"))



print("Streamlit app should be running...")