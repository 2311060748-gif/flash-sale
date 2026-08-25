<?xml version="1.0" encoding="UTF-8"?>
<TestSuiteEntity>
   <description>Test Suite chạy toàn bộ chức năng Đăng ký, Đăng nhập, Đăng xuất. Chạy theo thứ tự: Đăng ký → Validation Đăng ký → Đăng nhập → Validation Đăng nhập → Đăng xuất.</description>
   <name>TS_Auth_DangKy_DangNhap</name>
   <tag>auth,regression</tag>
   <isRerun>false</isRerun>
   <mailRecipient></mailRecipient>
   <numberOfRerun>0</numberOfRerun>
   <pageLoadTimeout>30</pageLoadTimeout>
   <rerunFailedTestCasesOnly>false</rerunFailedTestCasesOnly>
   <testSuiteGuid>ts-auth-full-suite</testSuiteGuid>
   <testCaseLink>
      <guid>tc-auth-01-register-valid</guid>
      <isReuseDriver>false</isReuseDriver>
      <isRun>true</isRun>
      <testCaseId>Test Cases/Auth/TC01_DangKy_HopLe</testCaseId>
   </testCaseLink>
   <testCaseLink>
      <guid>tc-auth-02-register-validation</guid>
      <isReuseDriver>false</isReuseDriver>
      <isRun>true</isRun>
      <testCaseId>Test Cases/Auth/TC02_DangKy_Validation</testCaseId>
   </testCaseLink>
   <testCaseLink>
      <guid>tc-auth-03-login-valid</guid>
      <isReuseDriver>false</isReuseDriver>
      <isRun>true</isRun>
      <testCaseId>Test Cases/Auth/TC03_DangNhap_HopLe</testCaseId>
   </testCaseLink>
   <testCaseLink>
      <guid>tc-auth-04-login-invalid</guid>
      <isReuseDriver>false</isReuseDriver>
      <isRun>true</isRun>
      <testCaseId>Test Cases/Auth/TC04_DangNhap_Validation</testCaseId>
   </testCaseLink>
   <testCaseLink>
      <guid>tc-auth-05-logout</guid>
      <isReuseDriver>false</isReuseDriver>
      <isRun>true</isRun>
      <testCaseId>Test Cases/Auth/TC05_DangXuat</testCaseId>
   </testCaseLink>
</TestSuiteEntity>
